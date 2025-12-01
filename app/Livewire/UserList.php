<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;

class UserList extends Component
{
    use WithPagination;
    public string $query = '';
    public function render()
    {
        return view('livewire.user-list',
            [
                'users' => \App\models\User::where('name', 'like', '%'.$this->query.'%')->paginate(5, pageName: 'user-list')
            ]
        );
    }
}
