<?php

namespace App\Http\Controllers;

use App\Http\Requests\validashon_food;
use App\Http\Resources\resource_customer;
use App\Models\airplane;
use App\Models\customer;
use App\Models\pilot;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function store(validashon_food $request)
    {
        $customer = customer::create($request->all());
        return response()->json(['message'=>'کاربر با موفقیت اضافه شد','data'=>$customer]);
    }

    public function show(customer $customer)
    {
        return response()->json(['message'=>'کاربر با موفقیت نمایش داده شد','data'=>new resource_customer($customer)]);
    }

    public function update(customer $customer,request $request)
    {
        $customer->update($request->all());
        $customer = customer::find($customer->id);
        return response()->json(['message:تغییر شما اعمال شد','data'=>$customer]);
    }

    public function delete(customer $customer)
    {
        $customer->delete();
        return response()->json(['message'=>'کاربر با موفقیت حذف شد','data'=>$customer]);
    }

    public function token(customer $customer)
    {
        $customerToken = $customer->createToken('User | Api');
        return response()->json(['message' => 'کاربر با موفقیت ثبت شد',
            'token' => $customerToken->plainTextToken  ,$customer]);
    }

}
