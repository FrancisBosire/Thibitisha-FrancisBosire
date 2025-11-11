<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSpecialityRequest;
use App\Http\Requests\UpdateSpecialityRequest;
use Illuminate\Http\Request;
use App\Models\Speciality;
use App\Rules\AlphaSpaces;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Log;

class SpecialitiesController extends Controller
{
  public function index()
  {
    $search = trim(request('search'));
        //check if search query exists
        if (request()->has('search')) {

            //validate
            $valid = request()->validate([
                'search' => [ new AlphaSpaces()],
            ]);
            // get search query
            $specialities = Speciality::where('name', 'like', "%$search%")->sortable()->paginate(env('PAGINATION_COUNT', 10));
            return view('specialities.index', compact('specialities'));
        }else{
            $specialities = Speciality::query()->sortable()->paginate(env('PAGINATION_COUNT', 10));
            return view('specialities.index', compact('specialities'));

        }
  }

  public function create()
  {
      return view('specialities.create');
  }
  public function store(StoreSpecialityRequest $request)
  {
      $speciality = new Speciality();
      $speciality->name = $request->name;
      $speciality->save();

      return redirect()->route('specialities.index')->with('success', 'Speciality created successfully.');
  }

  public function show(Speciality $speciality)
  {
      //
  }

  public function edit(Speciality $speciality)
  {
    
      return view('specialities.edit', compact('speciality'));
  }

  public function update(UpdateSpecialityRequest $request, Speciality $speciality)
  {
      
      $speciality->name = $request->name;
      $speciality->save();

      return redirect()->route('specialities.index')
      ->with('success', 'Speciality updated successfully.');
  }

  public function destroy(Speciality $speciality)
  {
      try {
          $speciality->delete();
          return redirect()->route('specialities.index')->with('success', 'Speciality deleted successfully.');
      } catch (QueryException $e) {

        Log::error('Failed to delete speciality: ' . $e->getMessage());
          return redirect()->route('specialities.index')->with('error', 'Cannot delete speciality because it has one or more sub-specialities.');
      }
  }
}
