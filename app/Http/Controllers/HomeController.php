<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Category;
use App\Models\Location;

class HomeController extends Controller
{
    public function index()
    {
        $menus = Menu::where('is_available', true)->with('category')->take(6)->get();
        $categories = Category::withCount('menus')->get();
        $locations = Location::active()->get();
        return view('welcome', compact('menus', 'categories', 'locations'));
    }

    public function menu()
    {
        $categories = Category::withCount('menus')->get();
        $menus = Menu::where('is_available', true)->with('category')->get();
        $selectedCategory = request('category');

        if ($selectedCategory) {
            $menus = Menu::where('is_available', true)
                ->whereHas('category', fn($q) => $q->where('slug', $selectedCategory))
                ->with('category')
                ->get();
        }

        return view('menu', compact('menus', 'categories', 'selectedCategory'));
    }

    public function locations()
    {
        $locations = Location::active()->get();
        return view('locations', compact('locations'));
    }
}
