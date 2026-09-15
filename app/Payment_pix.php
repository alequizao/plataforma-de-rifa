<?php

/*
 * Plataforma de Rifa · Desenvolvido por Alequizao <alequizao.dev@gmail.com>
 * https://github.com/alequizao · © 2026 Alequizao. Todos os direitos reservados.
 */
namespace App;

use App\Models\Participante;
use Illuminate\Database\Eloquent\Model;

class Payment_pix extends Model
{
    protected $table = 'payment_pix';

    protected $fillable = [
        'key_pix', 'participant_id',
    ];

    public function participante()
    {
        return $this->hasOne(Participante::class, 'id', 'participant_id')->first();
    }
}
