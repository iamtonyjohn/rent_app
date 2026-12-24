<?php

namespace Tests\Feature;

use App\Models\ElectricityBill;
use App\Models\House;
use App\Models\HouseRent;
use App\Models\Member;
use App\Models\Payment;
use App\Models\RentDue;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentAppTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $owner;
    private User $otherOwner;
    private House $house;
    private House $other;
    private Member $lead;
    private Member $mate;
    private Member $stranger;
    private int $n = 0;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = $this->user('admin', 'Admin');
        $this->owner = $this->user('owner', 'Owner One');
        $this->otherOwner = $this->user('owner', 'Owner Two');
        $this->house = $this->house('A', $this->owner);
        $this->other = $this->house('B', $this->otherOwner);
        $this->lead = $this->member('Lead Lal', $this->house);
        $this->mate = $this->member('Mate Mani', $this->house);
        $this->stranger = $this->member('Stranger Sam', $this->other);
        $this->house->update(['lead_member_id' => $this->lead->user_id]);

        $this->actingAs($this->admin)->post('/admin/dues/generate', ['house_id' => $this->house->id, 'month' => date('Y-m')]);
        $this->post('/admin/dues/generate', ['house_id' => $this->other->id, 'month' => date('Y-m')]);
        auth()->logout();
    }

    private function user(string $role, string $name): User
    {
        return User::create(['name' => $name, 'phone' => '900000000' . $this->n++, 'password' => 'secret123', 'role' => $role]);
    }

    private function house(string $name, User $owner): House
    {
        $house = House::create(['name' => $name, 'owner_id' => $owner->id]);
        HouseRent::create(['house_id' => $house->id, 'rent_amount' => 10000, 'effective_from' => '2026-01']);

        return $house;
    }

    private function member(string $name, House $house): Member
    {
        return Member::create(['user_id' => $this->user('member', $name)->id, 'house_id' => $house->id,
            'aadhaar_last4' => '1234', 'advance_amount' => 5000, 'joined_on' => '2026-01-01']);
    }

    private function payment(Member $member, int $amount): array
    {
        return ['member_id' => $member->id, 'amount' => $amount, 'paid_on' => date('Y-m-d'), 'mode' => 'cash'];
    }

    public function test_guests_cannot_reach_any_private_page(): void
    {
        foreach (['/admin/dashboard', '/admin/members', '/admin/dues', '/admin/payments', '/admin/houses', '/admin/owners',
            '/owner/dashboard', '/member/dashboard', '/member/house', '/reports'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
        $this->post('/admin/payments', $this->payment($this->mate, 1))->assertRedirect('/login');
        $this->assertSame(0, Payment::count());
    }

    public function test_owners_and_members_cannot_use_admin_pages(): void
    {
        foreach ([$this->owner, $this->lead->user] as $user) {
            $this->actingAs($user)->get('/admin/members')->assertForbidden();
            $this->post('/admin/payments', $this->payment($this->mate, 1))->assertForbidden();
            $this->delete('/admin/houses/' . $this->house->id)->assertForbidden();
        }
    }

    public function test_every_page_renders(): void
    {
        ElectricityBill::create(['house_id' => $this->house->id, 'month' => date('Y-m'), 'amount' => 900]);
        Payment::record($this->payment($this->mate, 100), $this->admin->id);

        foreach (['dashboard', 'owners', 'houses', 'members', 'dues', 'payments'] as $page) {
            $this->actingAs($this->admin)->get("/admin/$page")->assertOk();
        }
        $this->get('/reports')->assertOk();
        $this->actingAs($this->owner)->get('/owner/dashboard')->assertOk();
        $this->actingAs($this->lead->user)->get('/member/house')->assertOk();
        $this->get('/member/dashboard')->assertOk()->assertSee('5,000');
    }

    public function test_owner_sees_only_own_house_with_correct_totals(): void
    {
        Payment::record($this->payment($this->lead, 5000), $this->admin->id);
        Payment::record($this->payment($this->mate, 2000), $this->admin->id);

        $response = $this->actingAs($this->owner)->get('/owner/dashboard')
            ->assertOk()->assertSee('Lead Lal')->assertDontSee('Stranger Sam');
        $item = $response->viewData('houses')->first();

        $this->assertSame(7000, $item['collected']);
        $this->assertSame(3000, $item['pending']);
        $this->assertSame(['Paid', 'Partial'], $item['rows']->pluck('status')->all());
    }

    public function test_lead_records_payments_for_own_house_only(): void
    {
        $this->actingAs($this->lead->user)->post('/member/house/payments', $this->payment($this->mate, 500))
            ->assertSessionHas('success');
        $this->assertDatabaseHas('payments', ['member_id' => $this->mate->id, 'house_id' => $this->house->id,
            'collected_by' => $this->lead->user_id]);

        $this->post('/member/house/payments', $this->payment($this->stranger, 500))->assertForbidden();
        $this->actingAs($this->mate->user)->get('/member/house')->assertForbidden();
        $this->post('/member/house/payments', $this->payment($this->mate, 500))->assertForbidden();
        $this->assertSame(1, Payment::count());
    }

    public function test_lead_who_has_left_loses_rights(): void
    {
        $this->lead->update(['left_on' => '2026-01-31']);
        $this->actingAs($this->lead->user)->get('/member/house')->assertForbidden();
    }

    public function test_member_sees_only_own_records_and_documents(): void
    {
        Payment::record($this->payment($this->stranger, 4321), $this->admin->id);

        $this->actingAs($this->mate->user)->get('/member/dashboard')->assertOk()->assertDontSee('4,321');
        $this->get('/documents/' . $this->stranger->id . '/view/aadhaar')->assertForbidden();
        $this->get('/reports/member?' . $this->range(['member_id' => $this->stranger->id]))->assertForbidden();
        $this->get('/reports/house?' . $this->range(['house_id' => $this->house->id]))->assertForbidden();
    }

    private function range(array $extra): string
    {
        return http_build_query($extra + ['from' => date('Y-01-01'), 'to' => date('Y-m-d')]);
    }

    public function test_pdf_downloads_and_who_may_get_them(): void
    {
        Payment::record($this->payment($this->mate, 100), $this->admin->id);
        $house = '/reports/house?' . $this->range(['house_id' => $this->house->id]);
        $member = '/reports/member?' . $this->range(['member_id' => $this->mate->id]);

        foreach ([$this->admin, $this->owner, $this->lead->user] as $user) {
            foreach ([$house, $member] as $url) {
                $this->actingAs($user)->get($url)->assertOk()->assertHeader('content-type', 'application/pdf');
            }
        }
        $this->actingAs($this->mate->user)->get($member)->assertOk();
        $this->actingAs($this->otherOwner)->get($house)->assertForbidden();
        $this->get($member)->assertForbidden();
    }

    public function test_admin_can_edit_and_delete_records(): void
    {
        $this->actingAs($this->admin);
        $month = date('Y-m');

        $this->post('/admin/payments', $this->payment($this->mate, 100))->assertSessionHas('success');
        $payment = Payment::first();
        $this->put("/admin/payments/{$payment->id}", $this->payment($this->mate, 250))->assertSessionHas('success');
        $this->assertSame(250, $payment->fresh()->amount);
        $this->delete("/admin/payments/{$payment->id}")->assertSessionHas('success');
        $this->assertSoftDeleted($payment);

        $due = RentDue::where('member_id', $this->mate->id)->first();
        $this->put("/admin/dues/{$due->id}", ['amount_due' => 4000])->assertSessionHas('success');
        $this->assertSame(4000, $due->fresh()->amount_due);
        $this->delete("/admin/dues/{$due->id}")->assertSessionHas('success');

        $this->post('/admin/dues/electricity', ['house_id' => $this->house->id, 'month' => $month, 'amount' => 1000]);
        $bill = ElectricityBill::first();
        $this->put("/admin/bills/{$bill->id}", ['amount' => 1500])->assertSessionHas('success');
        $this->assertSame(1500, (int) RentDue::where('type', 'electricity')->sum('amount_due'));
        $this->delete("/admin/bills/{$bill->id}")->assertSessionHas('success');
        $this->assertSame(0, RentDue::where('type', 'electricity')->count());

        $this->put("/admin/members/{$this->mate->id}", ['name' => 'Renamed', 'phone' => $this->mate->user->phone,
            'house_id' => $this->house->id, 'aadhaar_last4' => '1111', 'joined_on' => '2026-01-01'])->assertSessionHas('success');
        $this->assertSame('Renamed', $this->mate->user->fresh()->name);

        $this->put("/admin/houses/{$this->house->id}", ['name' => 'A1', 'owner_id' => $this->owner->id,
            'lead_member_id' => $this->stranger->user_id])->assertSessionHasErrors('lead_member_id');

        $this->post('/admin/owners', ['name' => 'New', 'phone' => '8888888888', 'password' => 'secret123']);
        $new = User::where('phone', '8888888888')->first();
        $this->put("/admin/owners/{$new->id}", ['name' => 'Newer', 'phone' => '8888888888'])->assertSessionHas('success');
        $this->delete("/admin/owners/{$new->id}")->assertSessionHas('success');
    }

    public function test_records_with_money_history_cannot_be_deleted(): void
    {
        $this->actingAs($this->admin);

        $this->delete("/admin/members/{$this->mate->id}")->assertSessionHasErrors();
        $this->delete("/admin/houses/{$this->house->id}")->assertSessionHasErrors();
        $this->delete("/admin/owners/{$this->owner->id}")->assertSessionHasErrors();
        $this->delete('/admin/rents/' . $this->house->rents()->first()->id)->assertSessionHasErrors();

        $fresh = $this->member('No History', $this->other);
        $this->delete("/admin/members/{$fresh->id}")->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $fresh->user_id]);
    }

    public function test_member_with_pending_balance_cannot_be_moved(): void
    {
        $this->actingAs($this->admin)->put("/admin/members/{$this->mate->id}", ['name' => 'Mate', 'phone' => $this->mate->user->phone,
            'house_id' => $this->other->id, 'aadhaar_last4' => '1111', 'joined_on' => '2026-01-01'])->assertSessionHasErrors();
        $this->assertSame($this->house->id, $this->mate->fresh()->house_id);
    }
}
