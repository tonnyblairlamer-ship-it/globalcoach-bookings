<?php

namespace App\Http\Controllers;

use App\Models\Home;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
       return view('index');
    }

     public function about()
    {
       return view('about');
    }
   public function admin()
{
    // Fetch all bookings from the database
    $homes = Home::all();

    // Pass data to the admin view
    return view('admin', compact('homes'));
}


     public function book()
    {
       return view('book');
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
         $home = new Home();
    $home->name = $request->name;
    $home->phone = $request->phone;
    $home->route = $request->route;
    $home->travel_date = $request->travel_date;
    $home->seats = $request->seats;
    $home->save();

    // Redirect to the same page (or anywhere you prefer)
    return redirect()->back();
    }

    /**
     * Display the specified resource.
     *
     * @param  \App\Models\Home  $home
     * @return \Illuminate\Http\Response
     */
    public function show(Home $home)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  \App\Models\Home  $home
     * @return \Illuminate\Http\Response
     */
      public function edit($id)
    {
        $home = Home::find($id);
        return view('edit', ['home' => $home]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \App\Models\Home  $home
     * @return \Illuminate\Http\Response
     */
   public function update(Request $request, $id)

{
    $home = Home::find($id);
    $home->name = $request->input('name');
    $home->phone = $request->input('phone');
    $home->route = $request->input('route');
    $home->travel_date = $request->input('travel_date');
    $home->seats = $request->input('seats');
    $home->save();

    return redirect('admin')->with('success', 'Booking updated successfully!');
}

    /**
     * Remove the specified resource from storage.
     *
     * @param  \App\Models\Home  $home
     * @return \Illuminate\Http\Response
     */
       public function destroy($id)
{
    $home = Home::find($id);
    $home->delete();
    return back()->with('success', 'Booking deleted successfully!');
}
}
