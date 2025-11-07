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
    public function book()
    {
        return view('book');
    }

 public function admin()
{
    // If the user is NOT logged in, Laravel's auth middleware will handle redirecting to /login
    if (!auth()->check()) {
        return redirect('/login')->with('error', 'Please log in first.');
    }

    // If the logged-in user has no role yet, automatically make them admin
    if (auth()->user()->role === null) {
        auth()->user()->update(['role' => 'admin']);
    }

    // If the user IS logged in but not an admin
    if (auth()->user()->role !== 'admin') {
        return redirect('/login')->with('error', 'Access denied! Admins only.');
    }

    // ✅ If user is admin, show dashboard
    $homes = Home::all();
    return view('admin', compact('homes'));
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
        $home->name = $request->input('name');
        $home->phone = $request->input('phone');
        $home->route = $request->input('route');
        $home->travel_date  = $request->input('travel_date'); // ✅ matches migration
        $home->seats        = $request->input('seats');  
        $home->save();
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
