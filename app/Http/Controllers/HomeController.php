<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function ShowValue($id)
    {
        return "Employee Id is " . $id;
    }

    public function first_code()
    {
        return "Laravel To Welcome";
    }
    public function Add($n1, $n2)
    {
        return $n1 + $n2;
    }
      public function Items()
    {
        return "This is Items page";
    }

   public function print_data($firstname,$lastname) 
   {
      $z="Welcome";
        

      echo $firstname .' ' . $lastname ;
   }

    public function  student_data($st_name,$phone,$bus_no)
   {   

        echo "Student Name:"  . $st_name . "Phone No " . $phone . "Bus No" . $bus_no ;
  }

  public function cmp()
  {
     $name = 'Ahmed';
     $mail='ahmed@example.com';
     $phone = '787878787878';

     return view('company')
       ->with('x',$name)
       ->with('y',$mail)
       ->with('z',$phone) ;
}

public function camps()
  {
   $name = "saad";
   $mail= "saad@example.com";
   $phone = "1234567789";

   return view("company",['name'=>$name,'email'=>$mail,'phone'=>$phone]);
  }
   public function my_depts()
  {
     $dept1='Accounts';
     $dept2='Human Resource';
     $dept3= 'E-Commerce';
     $dept4= 'IT Information ';

     return view('depts',compact('dept1','dept2','dept3','dept4'));
  }

}  //


