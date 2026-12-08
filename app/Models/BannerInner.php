<?php

namespace App\Models;

use App\Traits\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;

class BannerInner extends Model
{
    use BelongsToTenant;

    public const PAGE_LABELS = [
        'sobre' => 'Sobre',
        'servicos' => 'Serviços',
        'produtos' => 'Produtos',
        'contato' => 'Contato',
        'empreendimento' => 'Empreendimento',
    ];

    protected $fillable = [
        'title',
        'page',
        'description',
        'path_image',
    ];
}
