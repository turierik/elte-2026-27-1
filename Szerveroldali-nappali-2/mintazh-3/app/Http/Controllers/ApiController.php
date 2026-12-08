<?php

namespace App\Http\Controllers;

use App\Models\Pizza;
use App\Models\Customer;
use App\Models\Topping;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Http\Requests\StorePizzaRequest;
use Illuminate\Http\Request;

class ApiController extends Controller
{
    public function task1(){
        return Pizza::all() -> toResourceCollection();
    }

    public function task2(string $customer){
        Validator::make([
            "customer" => $customer
        ], [
            "customer" => "required|integer"
        ]) -> validate();
        $customer = Customer::findOrFail($customer);
        return $customer -> pizzas -> toResourceCollection();
    }

    public function task3(StorePizzaRequest $request){
        $validated = $request -> validated();
        // $validated["name"] ??= null;
        // $validated["cheese_crust"] ??= false;
        $pizza = Pizza::create($validated);
        // return $pizza;
        $pizza = Pizza::find($pizza -> id); // default fields
        return response() -> json($pizza -> toResource(), 201); // force 201 after find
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

    public function task5(){
        return Topping::withSum('pizzas', 'pizza_topping.amount') -> get() -> map(function($topping){
            return [
                "id" => $topping -> id,
                "name" => $topping -> name,
                "price" => $topping -> price,
                "created_at" => $topping -> created_at,
                "updated_at" => $topping -> updated_at,
                "ordered" => $topping -> pizzas_sum_pizza_toppingamount ?? 0,
                "profit" => $topping -> price * $topping -> pizzas_sum_pizza_toppingamount
            ];
        }) -> sortByDesc("profit") -> values() -> all();
    }

    public function task6(Request $request){
        $validated = $request -> validate([
            "email" => "required|string|email",
            "password" => "required|string|min:8"
        ]);
        if (Auth::attempt($validated)){
            // jó volt minden, adjunk neki tokent :)
            $user = Customer::where('email', $validated['email']) -> first();
            $token = $user -> createToken("myWebshopToken");
            return response() -> json(["token" => $token -> plainTextToken], 201);
        } else {
            // hoppá
            return response() -> json(["message" => "Login failed."], 401);
        }
    }

    public function task7(Request $request, string $pizza){
        $user = $request -> user();

        Validator::make([
            "pizza" => $pizza
        ], [
            "pizza" => "required|integer"
        ]) -> validate();
        $pizza = Pizza::findOrFail($pizza);

        Gate::authorize('update', $pizza);

        $validated = $request -> validate([
            "toppings" => "required|array",
            "toppings.*" => "string|exists:toppings,name"
        ]);

        $counts = array_count_values($validated["toppings"]);

        $toppings = Topping::whereIn('name', $validated["toppings"]) -> get() -> mapWithKeys(function($t) use ($counts){
            return [$t -> id => ["amount" => $counts[$t -> name]]];
        });

        $pizza -> toppings() -> sync($toppings);
        return $this -> task4($pizza -> id);
    }
}
