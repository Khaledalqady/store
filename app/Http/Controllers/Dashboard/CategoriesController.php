<?php

namespace App\Http\Controllers\Dashboard;

use App\Models\Category;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Gate;
use App\Http\Requests\CategoryRequest;
use Illuminate\Support\Facades\Storage;

class CategoriesController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {

        $request= request();
       // select a.*, b.name as parent_name
       // from categories as a
       // left join categories as b on b.id = a.parent_id

         $categories = Category::with('parent')
        // leftJoin('categories as parents', 'parents.id', '=', 'categories.parent_id')
        // ->select([
        //     'categories.*',
        //     'parents.name as parent_name'
        // ])
        // ->select('categories.*')
        // ->selectRaw('(select count(*) from products where and status = 'active' and category_id = categories.id) as products_count')
        ->withCount([
            'products as products_number' => function($query){
                $query->where('status','active');
            }
        ])
        ->filter($request->query())
        ->orderBy('categories.name')
        ->paginate();
       
        return response()->view('dashboard.categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        if(Gate::denies('categories.create')){
            abort(403);
        }
        $parents = Category::all();
        $category = new Category();
        return response()->view('dashboard.categories.create', compact('category','parents'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        Gate::authorize('categories.create');
        $clean_data = $request->validate(Category::rules(),[
            'required' => 'this is field (:attribute) is required',
            'name.unique' => 'this is name already exists'
        ]);

        $request->merge(([
            'slug' => Str::slug($request->post('name'))
        ]));

        $data = $request->except('image');
        $data['image'] = $this->uploadImage($request);

      
        $category = Category::create($data);

        $categories = Category::all();
        return response()->view('dashboard.categories.index', [
            'categories' => $categories,
            'message' => 'Category created successfully'
        ]);
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show(Category $category)
    {
        return view('dashboard.categories.show',[
            'category' => $category
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        try{
       $category =  Category::findOrFail($id);
        }catch(\Exception $e){
            return redirect()->route('dashboard.categories.index')
                ->with('info', 'Category not found');
        }

       //select * from categories where id <> $id
       // and (parent_id is null or parent_id <>$id)
       $parents = Category::where('id', '<>', $id)
       ->where(function($query) use($id){
        $query->whereNull('parent_id')
       ->orwhere('parent_id', '<>',$id);
       })
       ->get();
       return view('dashboard.categories.edit', compact('category', 'parents'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(CategoryRequest $request, $id)
    {
        //  $request->validate(Category::rules($id));
        $category = Category::findOrFail($id);
        $old_image = $category->image;
        $data = $request->except('image');
        $new_image = $this->uploadImage($request);
        if($new_image){
            $data['image'] = $new_image;
        }
        $category->update($data);

        if ($old_image && $new_image){
            Storage::delete('public/' . $old_image);
        }
        return redirect()->route('dashboard.categories.index')
        ->with('success', 'category updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        Gate::authorize('categories.delete');
        $category = Category::findOrFail($id);
        $category->delete();
       
       

        return redirect()->route('dashboard.categories.index')
        ->with('success', 'category deleted successfully');
    }

    protected function uploadImage(Request $request){
        if(!$request->hasFile('image')){
            return;
        }
            $file = $request->file('image');
            $path = $file->store('uploads', 'public');
            return $path;
        
    }

       public function trash(){

        $categories = Category::onlyTrashed()->paginate();
        return view('dashboard.categories.trash',compact('categories'));

       }

       public function restore(Request $request,$id){

        $category = Category::onlyTrashed()->findOrFail($id);
        $category->restore();

        return redirect()->route('dashboard.categories.trash')
        ->with('success','Category restored successfully');
       }

       public function forceDelete($id){

        $category = Category::onlyTrashed()->findOrFail($id);
        $category->forceDelete();

         if($category->image){
            Storage::delete('public/' . $category->image);
        }

        return redirect()->route('dashboard.categories.trash')
        ->with('success', 'Category deleted permanently successfully');
       }
}
