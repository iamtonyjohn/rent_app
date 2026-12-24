<?php

namespace App\Http\Controllers;

use App\Models\House;
use App\Models\Member;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class ReportController extends Controller
{
    /** Houses whose full records this user may download. */
    private function houses()
    {
        $user = Auth::user();

        return match ($user->role) {
            'admin' => House::orderBy('name')->get(),
            'owner' => $user->houses()->orderBy('name')->get(),
            default => collect([House::ledBy($user)])->filter()->values(),
        };
    }

    /** Members this user may download, keyed by member id. */
    private function members()
    {
        $user = Auth::user();

        if ($user->role === 'admin') return Member::with(['user', 'house'])->get()->keyBy('id');

        $list = $this->houses()->flatMap(fn ($h) => Member::with(['user', 'house'])
            ->where('house_id', $h->id)
            ->orWhereIn('id', $h->dues()->distinct()->pluck('member_id'))
            ->get());

        if ($user->member) $list->push($user->member->load(['user', 'house']));

        return $list->keyBy('id');
    }

    public function index()
    {
        return view('reports.index', ['houses' => $this->houses(), 'members' => $this->members()]);
    }

    private function range(Request $request): array
    {
        $data = $request->validate([
            'from' => 'required|date_format:Y-m-d',
            'to' => 'required|date_format:Y-m-d|after_or_equal:from',
        ]);

        return [$data['from'], $data['to']];
    }

    /** Opening balance, dues, payments and closing balance. Dues count by whole month. */
    private function figures(Builder|\Illuminate\Database\Eloquent\Relations\Relation $dues, $payments, string $from, string $to): array
    {
        $fromMonth = substr($from, 0, 7);
        $toMonth = substr($to, 0, 7);

        $opening = (int) (clone $dues)->where('month', '<', $fromMonth)->sum('amount_due')
            - (int) (clone $payments)->where('paid_on', '<', $from)->sum('amount');

        $dueRows = (clone $dues)->with(['member.user', 'house'])
            ->whereBetween('month', [$fromMonth, $toMonth])->orderBy('month')->orderBy('type')->get();
        $paymentRows = (clone $payments)->with(['member.user', 'house'])
            ->whereBetween('paid_on', [$from, $to])->orderBy('paid_on')->orderBy('id')->get();

        return [
            'opening' => $opening,
            'dueTotal' => (int) $dueRows->sum('amount_due'),
            'paidTotal' => (int) $paymentRows->sum('amount'),
            'closing' => $opening + (int) $dueRows->sum('amount_due') - (int) $paymentRows->sum('amount'),
            'dues' => $dueRows,
            'payments' => $paymentRows,
        ];
    }

    public function house(Request $request)
    {
        [$from, $to] = $this->range($request);
        $house = $this->houses()->firstWhere('id', (int) $request->query('house_id'));
        abort_unless($house, 403);

        $ids = $house->dues()->pluck('member_id')
            ->merge($house->payments()->pluck('member_id'))
            ->merge($house->members()->pluck('id'))->unique();

        $rows = Member::with('user')->whereIn('id', $ids)->get()->map(fn ($m) => ['name' => $m->user->name]
            + $this->figures($m->dues()->where('house_id', $house->id), $m->payments()->where('house_id', $house->id), $from, $to))
            ->filter(fn ($r) => $r['opening'] || $r['dueTotal'] || $r['paidTotal'])
            ->values();

        $total = $this->figures($house->dues(), $house->payments(), $from, $to);
        $bills = $house->bills()->whereBetween('month', [substr($from, 0, 7), substr($to, 0, 7)])->orderBy('month')->get();

        return Pdf::loadView('reports.house', compact('house', 'rows', 'total', 'bills', 'from', 'to'))
            ->download('house-' . Str::slug($house->name) . "-{$from}-to-{$to}.pdf");
    }

    public function member(Request $request)
    {
        [$from, $to] = $this->range($request);
        $member = $this->members()->get((int) $request->query('member_id'));
        abort_unless($member, 403);

        // Owners and leads only get the records that belong to their own house(s)
        $user = Auth::user();
        $houseIds = ($user->role === 'admin' || $member->user_id === $user->id) ? null : $this->houses()->pluck('id');

        $dues = $member->dues()->when($houseIds, fn ($q) => $q->whereIn('house_id', $houseIds));
        $payments = $member->payments()->when($houseIds, fn ($q) => $q->whereIn('house_id', $houseIds));
        $data = $this->figures($dues, $payments, $from, $to);

        return Pdf::loadView('reports.member', compact('member', 'data', 'from', 'to'))
            ->download('member-' . Str::slug($member->user->name) . "-{$from}-to-{$to}.pdf");
    }
}
