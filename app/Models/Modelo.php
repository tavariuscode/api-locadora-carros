<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Modelo extends Model
{
    use HasFactory;
    protected $fillable = ['nome','marca_id','imagem','numero_portas','lugares','air_bag','abs'];

    public function rules() {
        return [
            'marca_id' => 'exists:marcas,id',
            'nome' => 'required|unique:modelos,nome,'.$this->id.'|min:3',
            'imagem' => 'required|file|mimes:png,jpeg,jpg',
            'numero_portas' => 'required|integer|digits_between:1,5', //(1,2,3,4,5)
            'lugares' => 'required|integer|digits_between:1,2',
            'air_bag' => 'required|boolean', // true, false, 1, 0, "1", "0"
            'abs' => 'required|boolean'
        ];
        /* 1) tabela
           2) nome da coluna que será pesquisada na tabela
           3) id do registro que será desconsiderado na pesquisa

        */
    }

    public function marca() {
        // um modelo pertence a marca
        return $this->belongsTo('App\Models\Marca');
    }

}
