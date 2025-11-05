<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [

            'txtnombre' => 'string|max:255',
            'txtfoto' => 'image|mimes:png,jpg,jpeg|nullable',
            'dprecio' => 'numeric|min:1',
            'istock' => 'numeric|min:1',
            'iidcategoria' => 'numeric|exists:tbl_categorias,iid'
            
        ];
    }


     public function messages(): array
    {
        return 
        [
            'txtfoto.image' => 'El formato debe ser una imagen',
            'txtfoto.mimes' => 'Solo se permiten imagenes png, jpg o jpeg',
            'dprecio.min' => 'El precio del producto debe ser mayor a 0',
            'istock.min' => 'El stock debe ser mayor a 0',
            'iidcategoria.exists' => 'La categoria no existe o no se encuentra registrada'
        ];
        
    }

     protected function failedValidation(Validator $validator)
    {

        throw new HttpResponseException(

            response()->json([
                'status' => false,
                'message' => 'Campo(s) invalido(s) o erroneo(s)',
                'warning' => $validator->errors(),
                'code' => 400
            ],400)
            );
    }








}
