<?php
// app/Models/Scopes/OutletScope.php
namespace App\Models\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;
use Illuminate\Support\Facades\Auth;

class OutletScope implements Scope
{
    public function apply(Builder $builder, Model $model): void
    {
        if (Auth::check() && Auth::user()->outlet_id) {
            $builder->where('outlet_id', Auth::user()->outlet_id);
        }
    }
}
?>
