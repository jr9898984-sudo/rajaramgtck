<?php

namespace Database\Seeders;

use App\Models\EmpFormDetailModel;
use App\Models\EmpFormFieldDetailModel;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class emp_form_details extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Personal Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'First Name','form_filed_id'=>'first_name','input_type'=>'text']);
    }
}
