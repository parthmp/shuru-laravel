<?php

namespace App\Http\Controllers;

use App\Events\TestEvent;
use Illuminate\Http\Request;

class ApiController extends Controller{
	
    public function index(Request $request){
		//TestEvent::dispatch('from index method');
		return 'index method to show all data'; //GET
	}

	public function store(Request $request){
		return 'store method to save data'; //POST
	}

	public function create(Request $request){
		return 'create method to show a page to a user where user can fill data to submit to store'; //GET
	}

	public function show(Request $request, int $id){
		return 'show method to show particular record '.$id; //GET
	}

	public function update(Request $request, int $id){
		return 'update method to update a particular record '.$id; //PUT and PATCH
	}

	public function destroy(Request $request, int $id){
		return 'destroy method to delete a particular record '.$id; //DELETE
	}

	public function edit(Request $request, int $id){
		return 'edit method to fetch a particular record to edit '.$id; //GET
	}

}
