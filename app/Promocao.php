<?php

/*
 * Plataforma de Rifa · Desenvolvido por Alequizao <alequizao.dev@gmail.com>
 * https://github.com/alequizao · © 2026 Alequizao. Todos os direitos reservados.
 */
namespace App;

use Illuminate\Database\Eloquent\Model;

class Promocao extends Model
{
    protected $table = 'promocoes';
    protected $fillable = [
        'qtdNumeros',
        'ordem',
        'desconto',
        'valor',
        'product_id'
    ];

    public function valorFormatted()
    {
        return number_format($this->valor, 2, ",", ".");
    }
}
