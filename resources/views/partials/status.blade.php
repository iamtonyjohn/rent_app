<span class="badge bg-{{ ['Paid' => 'success', 'Partial' => 'warning text-dark', 'Unpaid' => 'danger'][$status] ?? 'secondary' }}">{{ $status }}</span>
