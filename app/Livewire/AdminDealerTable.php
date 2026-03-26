<?php

namespace App\Livewire;

use App\Models\Dealer;
use Livewire\Component;
use Livewire\WithPagination;

class AdminDealerTable extends Component
{
    use WithPagination;

    public string $search = '';
    public string $statusFilter = '';

    protected $queryString = [
        'search' => ['except' => ''],
        'statusFilter' => ['except' => ''],
    ];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatusFilter()
    {
        $this->resetPage();
    }

    public function approve(int $dealerId)
    {
        $dealer = Dealer::findOrFail($dealerId);
        $dealer->update(['status' => 'approved']);
        session()->flash('success', "نمایندگی «{$dealer->shop_name}» تأیید شد.");
    }

    public function reject(int $dealerId)
    {
        $dealer = Dealer::findOrFail($dealerId);
        $dealer->update(['status' => 'rejected']);
        session()->flash('success', "نمایندگی «{$dealer->shop_name}» رد شد.");
    }

    public function deleteDealer(int $dealerId)
    {
        $dealer = Dealer::findOrFail($dealerId);
        $dealer->user->delete();
        $dealer->delete();
        session()->flash('success', 'نمایندگی با موفقیت حذف شد.');
    }

    public function render()
    {
        $dealers = Dealer::with('user')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('shop_name', 'like', "%{$this->search}%")
                      ->orWhere('city', 'like', "%{$this->search}%")
                      ->orWhere('phone', 'like', "%{$this->search}%")
                      ->orWhereHas('user', function ($uq) {
                          $uq->where('name', 'like', "%{$this->search}%");
                      });
                });
            })
            ->when($this->statusFilter, function ($query) {
                $query->where('status', $this->statusFilter);
            })
            ->latest()
            ->paginate(15);

        return view('livewire.admin-dealer-table', compact('dealers'));
    }
}
