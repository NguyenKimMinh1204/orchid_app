<?php

namespace App\Orchid\Screens;

use Orchid\Screen\Screen;
use Orchid\Support\Facades\Layout;

class CategoryScreen extends Screen
{
    public $name = 'Categories';

    public function query(): array
    {
        return [
            'categories' => \App\Models\Category::paginate(),
        ];
    }

    public function commandBar(): array
    {
        return [
            \Orchid\Screen\Actions\ModalToggle::make('Add Category')
                ->modal('editCategoryModal')
                ->method('createOrUpdate')
                ->icon('bs.plus-circle'),
        ];
    }

    public function layout(): array
    {
        return [
            \App\Orchid\Layouts\Category\CategoryListLayout::class,
            Layout::modal('editCategoryModal', \App\Orchid\Layouts\Category\CategoryEditLayout::class)
                ->title('Edit Category')
                ->async('loadCategory'),
        ];
    }

    // Tạo hoặc cập nhật
    public function createOrUpdate(\Illuminate\Http\Request $request)
    {
        $data = $request->get('category');
        $category = \App\Models\Category::updateOrCreate(
            ['id' => $data['id'] ?? null],
            ['name' => $data['name']],
        );
        \Orchid\Support\Facades\Toast::info($category->wasRecentlyCreated ? 'Category created.' : 'Category updated.');
    }

    // Xóa
    public function remove(\Illuminate\Http\Request $request)
    {
        $id = $request->get('id');
        \App\Models\Category::findOrFail($id)->delete();
        \Orchid\Support\Facades\Toast::info('Category deleted.');
    }

    // Load category data for editing
    public function loadCategory(\Illuminate\Http\Request $request)
    {
        $id = $request->get('id');
        $category = \App\Models\Category::find($id);

        return [
            'category' => $category ? $category->toArray() : null,
        ];
    }
}
