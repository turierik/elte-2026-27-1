<?php

namespace App\Http\Controllers;

use App\Models\Pizza;
use App\Models\Customer;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function task1(){
        return Pizza::all();
    }

    public function task2(string $customer){
        Validator::make([
            "customer" => $customer
        ], [
            "customer" => "required|integer"
        ]) -> validate();
        $customer = Customer::findOrFail($customer);
        return $customer -> pizzas;
    }

    public function task3(Request $request){
        $validated = $request -> validate([
            "name" => "string",
            "size" => "required|integer|in:24,32,50",
            "base" => "required|string|in:tomato,cream,bbq,none",
            "cheese_crust" => "boolean",
            "customer_id" => "required|integer|exists:customers,id"
        ]);
        // $validated["name"] ??= null;
        // $validated["cheese_crust"] ??= false;
        $pizza = Pizza::create($validated);
        // return $pizza;
        $pizza = Pizza::find($pizza -> id); // default fields
        return response() -> json($pizza, 201); // force 201 after find
    }

    public function task4(string $pizza){
        Validator::make([
            "pizza" => $pizza
        ], [
            "pizza" => "required|integer"
        ]) -> validate();
        $pizza = Pizza::findOrFail($pizza);
        return $pizza -> toppings -> map(function($topping){
            return [
                "name" => $topping -> name,
                "amount" => $topping -> pivot -> amount
            ];
        });
    }
}
