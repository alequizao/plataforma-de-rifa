<?php

/*
 * Plataforma de Rifa · Desenvolvido por Alequizao <alequizao.dev@gmail.com>
 * https://github.com/alequizao · © 2026 Alequizao. Todos os direitos reservados.
 */
namespace App;

use Illuminate\Database\Eloquent\Model;

class CompraAutomatica extends Model
{
    protected $table = 'compras_automaticas';

    protected $fillable = [
        'product_id',
        'qtd',
        'popular'
    ];
}
