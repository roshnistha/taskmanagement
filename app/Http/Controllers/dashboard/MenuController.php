<?php

namespace App\Http\Controllers\dashboard;

use App\Menu;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use stdClass;

class MenuController extends Controller
{
    public function __construct(){
        $this->middleware('auth');
    }

    public function index(){
        $result =  Menu::get();
        return view('dashboard.menulist')
            ->with('data', $result);
    }

    public function create(){
        $objMenu=new StdClass();
        $objMenu->id = '';
        $objMenu->menu_name = '';
        $objMenu->menu_slug = '';
        $objMenu->menu_order = '';
        $objMenu->menu_parent = '';
        $objMenu->status = '';
//        $menu_type = Menutype::where('status', '=', '1')->get()->toArray();
        return view('dashboard/menuadd')
            ->with('data', $objMenu)
//            ->with('menu_type', $menu_type)
            ->with('route', 'add');
    }
    public function postCreate(Request $request) {
        $formdata = $request->formdata;
//         echo '<pre>';
//         print_r($formdata);
//         echo '</pre>';
//         exit();
        $formdata['menu_slug'] = (!empty($formdata['menu_slug']))?$formdata['menu_slug']:str_replace(" ","-", strtolower($formdata['menu_name']));
        $formdata['menu_order'] = (!empty($formdata['menu_order']))?$formdata['menu_order']:0;
        $formdata['menu_parent'] = (!empty($formdata['menu_parent']))?$formdata['menu_parent']:0;

        $objMenu = new Menu();
        $objMenu->menu_name = $formdata['menu_name'];
        $objMenu->menu_slug = $formdata['menu_slug'];
        $objMenu->menu_order = $formdata['menu_order'];
        $objMenu->menu_parent = $formdata['menu_parent'];
        $objMenu->status = $formdata['status'];
        if($objMenu->save())
            return redirect('dashboard/menu')->with('success', 'Menu added successfully!');
        else
            return redirect('dashboard/menu')->with('error', 'Menu cannot be added!');

    }
    public function update($menuId = '') {
        $objMenu = Menu::find($menuId);
        if($menuId == '' || is_null($objMenu)):
            return redirect('dashboard/menu')->with('error', 'No Menu Selected!');
        else:
//            $menu_type = Menutype::where('status', '=', '1')->get()->toArray();
            return view('dashboard/menuadd')
                ->with('route', 'edit')
//                ->with('menu_type',$menu_type)
                ->with('data', $objMenu);
        endif;
    }

    public function postUpdate(Request $request) {
        $formdata = $request->formdata;
        $objMenu = Menu::find($formdata['id']);
        $objMenu->menu_name = $formdata['menu_name'];
        $objMenu->menu_slug = $formdata['menu_slug'];
        $objMenu->menu_order = $formdata['menu_order'];
        $objMenu->menu_parent = $formdata['menu_parent'];
        $objMenu->status = $formdata['status'];
        $objMenu->save();
        return redirect('dashboard/menu')->with('success', 'Menu updated successfully!');
    }

    public function delete($menuId) {
        $objMenu = Menu::find($menuId);
        $objMenu->delete();
        return redirect('dashboard/menu')->with('error', 'Menu deleted successfully!');

    }
}
