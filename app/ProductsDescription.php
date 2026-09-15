<?php

/*
 * Plataforma de Rifa · Desenvolvido por Alequizao <alequizao.dev@gmail.com>
 * https://github.com/alequizao · © 2026 Alequizao. Todos os direitos reservados.
 */
namespace App;

use Illuminate\Database\Eloquent\Model;

class ProductsDescription extends Model
{
    
    protected $fillable  = ['id', 'description', 'video'];
    
    /*public function product_description(){
        return $this->belongsTo(Product::class);
    }*/
}
