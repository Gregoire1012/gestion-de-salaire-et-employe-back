<?php
namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EmployeeRequest extends FormRequest {
  public function authorize() { return true; }
  public function rules() {
    return [
      'nom'=>'required|string|max:150',
      'prenom'=>'required|string|max:150',
      'email'=>'nullable|email',
      'telephone'=>'nullable|string|max:40',
      'adresse'=>'nullable|string|max:255',
      'dateEmbauche'=>'nullable|date',
      'departement'=>'nullable|string|max:120',
      'poste'=>'nullable|string|max:120',
      'salaire'=>'nullable|numeric',
      'contrat'=>'nullable|string|max:40',
      'active'=>'sometimes|boolean'
    ];
  }
}
