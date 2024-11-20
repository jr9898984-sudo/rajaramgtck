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
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Personal Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Middle Name','form_filed_id'=>'middle_name','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Personal Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Last Name','form_filed_id'=>'last_name','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Personal Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Date of Birth','form_filed_id'=>'date_of_birth','input_type'=>'date']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Personal Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Title','form_filed_id'=>'title','input_type'=>'select']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Personal Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Place of Birth','form_filed_id'=>'place_of_birth','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Personal Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Gender','form_filed_id'=>'gender','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Personal Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Father Name','form_filed_id'=>'father_name','input_type'=>'text']);
     $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Personal Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Mother Name','form_filed_id'=>'mother_name','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Personal Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Marital Status','form_filed_id'=>'marital_status','input_type'=>'select']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Personal Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Religion','form_filed_id'=>'religion','input_type'=>'select']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Personal Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Nationality','form_filed_id'=>'nationality','input_type'=>'select']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Personal Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Blood Group','form_filed_id'=>'blood_group','input_type'=>'select']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Personal Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Physical Handicapped','form_filed_id'=>'physical_handicapped','input_type'=>'select']);
       

       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Contact Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Mobile Number','form_filed_id'=>'mobile_number','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Contact Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Alternate Mobile Number','form_filed_id'=>'alternate_mobile_number','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Contact Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Official Email ID','form_filed_id'=>'official_email','input_type'=>'email']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Contact Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Personal Email ID','form_filed_id'=>'personal_email','input_type'=>'email']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Contact Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Work Phone Number','form_filed_id'=>'work_phone_number','input_type'=>'text']);
       

       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Address Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Country','form_filed_id'=>'current_country','input_type'=>'select']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Address Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'State','form_filed_id'=>'current_state','input_type'=>'select']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Address Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'City','form_filed_id'=>'current_city','input_type'=>'select']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Address Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Postal Code','form_filed_id'=>'current_zip_code','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Address Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Street Address','form_filed_id'=>'current_address_line1','input_type'=>'text']);
       
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Address Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Country','form_filed_id'=>'permanent_country','input_type'=>'select']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Address Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'State','form_filed_id'=>'permanent_state','input_type'=>'select']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Address Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'City','form_filed_id'=>'permanent_city','input_type'=>'select']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Address Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Postal Code','form_filed_id'=>'permanent_zip_code','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Address Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Street Address','form_filed_id'=>'permanent_address_line1','input_type'=>'text']);
       

       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Bank Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Bank Name','form_filed_id'=>'bank_name','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Bank Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'A/C Holder Name','form_filed_id'=>'account_holder_name','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Bank Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Bank A/C Number','form_filed_id'=>'bank_account_number','input_type'=>'tel']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Bank Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'IFSC Code','form_filed_id'=>'ifsc_code','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Bank Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Upload Bank Document','form_filed_id'=>'bank_doc_image_path','input_type'=>'file']);
       

       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Identity Information']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Aadhaar Number','form_filed_id'=>'aadhaar_card_number','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Identity Information']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Upload Aadhaar Document','form_filed_id'=>'adhar_image_path','input_type'=>'file']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Identity Information']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'PAN Number','form_filed_id'=>'pan_card_number','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Identity Information']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Upload PAN Document ','form_filed_id'=>'pdf_image_path','input_type'=>'file']);
       

       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Number of Years of Experience','form_filed_id'=>'years_of_experience','input_type'=>'number']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Employee ID','form_filed_id'=>'employee_id','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Group Date of Joining','form_filed_id'=>'group_date_of_joining','input_type'=>'date']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Department ','form_filed_id'=>'department','input_type'=>'select']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'International Worker','form_filed_id'=>'international_worker','input_type'=>'select']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Designation ','form_filed_id'=>'designation','input_type'=>'select']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Education Qualification ','form_filed_id'=>'education_qualification','input_type'=>'select']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Reporting Manager Name','form_filed_id'=>'reporting_manager_name','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Group Name','form_filed_id'=>'company_id','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Entity Name','form_filed_id'=>'company_entity_id','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Branch Name','form_filed_id'=>'company_branch_id','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Business Unit','form_filed_id'=>'business_unit','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Entity Date of Joining','form_filed_id'=>'entity_date_of_joining','input_type'=>'date']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Grade','form_filed_id'=>'grade','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Band','form_filed_id'=>'band','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Working Location Code','form_filed_id'=>'working_location_code','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Working Location Name','form_filed_id'=>'working_location_name','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Working State','form_filed_id'=>'working_state','input_type'=>'select']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Working City','form_filed_id'=>'working_city','input_type'=>'select']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Working Zone','form_filed_id'=>'working_zone','input_type'=>'select']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Statutory Location Code','form_filed_id'=>'statutory_location_code','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Statutory Location Name','form_filed_id'=>'statutory_location_name','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Statutory State','form_filed_id'=>'statutory_state','input_type'=>'select']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Statutory City','form_filed_id'=>'statutory_city','input_type'=>'select']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Statutory Zone','form_filed_id'=>'statutory_zone','input_type'=>'select']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Employment Type','form_filed_id'=>'employment_type','input_type'=>'select']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Start Date','form_filed_id'=>'start_date','input_type'=>'date']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'End Date','form_filed_id'=>'end_date','input_type'=>'date']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'PF Type','form_filed_id'=>'pf_type','input_type'=>'select']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'UAN Number','form_filed_id'=>'uan_number','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'PF Number','form_filed_id'=>'pf_number','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'UAN Linked','form_filed_id'=>'uan_linked','input_type'=>'select']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'ESIC Number','form_filed_id'=>'esic_number','input_type'=>'text']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Employee Status','form_filed_id'=>'employee_status','input_type'=>'file']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Date of Resignation','form_filed_id'=>'date_of_resignation','input_type'=>'date']);
        $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Date of Last Working Day','form_filed_id'=>'date_of_last_working_day','input_type'=>'date']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Reason for Last Working Day','form_filed_id'=>'reason_for_resignation','input_type'=>'select']);
       $form_id= EmpFormDetailModel::updateOrCreate([ 'form_name' => 'Job Details']);
       EmpFormFieldDetailModel::updateOrCreate(['form_id'=>$form_id->form_id,'field_name'=>'Are you a member of Pension Fund?','form_filed_id'=>'pension_fund','input_type'=>'select']);
       









    }
    }

