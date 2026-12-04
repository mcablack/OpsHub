<?php

namespace App\Modules\Identity\Concerns;

use App\Modules\Identity\Models\Company;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Auth;

/**
 * Isolamento multiempresa.
 *
 * Diferente do desafioTarefas (que adicionava o scope num middleware), o scope
 * fica no próprio model: qualquer consulta feita com um usuário autenticado já
 * sai filtrada por company_id, e o company_id é preenchido sozinho ao criar.
 * Assim um módulo novo só precisa usar o trait para ganhar o isolamento.
 */
trait BelongsToCompany
{
    public static function bootBelongsToCompany(): void
    {
        static::addGlobalScope('company', function (Builder $query): void {
            if ($companyId = Auth::user()?->company_id) {
                $query->where($query->qualifyColumn('company_id'), $companyId);
            }
        });

        static::creating(function ($model): void {
            if (! $model->company_id && ($companyId = Auth::user()?->company_id)) {
                $model->company_id = $companyId;
            }
        });
    }

    /** @return BelongsTo<Company, $this> */
    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
