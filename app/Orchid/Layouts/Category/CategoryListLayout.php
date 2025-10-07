<?php

declare(strict_types=1);

namespace App\Orchid\Layouts\Category;

use App\Models\Category;
use Orchid\Screen\Actions\Button;
use Orchid\Screen\Actions\DropDown;
use Orchid\Screen\Actions\ModalToggle;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Layouts\Table;
use Orchid\Screen\TD;

class CategoryListLayout extends Table
{
    public $target = 'categories'; // key returned in Screen::query()

    public function columns(): array
    {
        return [
            TD::make('name', __('Name'))
                ->sort()
                ->cantHide()
                ->filter(Input::make())
                ->render(fn (Category $item) => $item->name),

            TD::make('created_at', __('Created'))
                ->sort()
                ->render(fn (Category $item) => optional($item->created_at)->toDateTimeString()),

            TD::make(__('Actions'))
                ->align(TD::ALIGN_CENTER)
                ->width('100px')
                ->render(fn (Category $item) => DropDown::make()
                    ->icon('bs.three-dots-vertical')
                    ->list([
                        ModalToggle::make(__('Edit'))
                            ->modal('editCategoryModal')
                            ->modalTitle(__('Edit :name', ['name' => $item->name]))
                            ->method('createOrUpdate')
                            ->asyncParameters([
                                'id' => $item->id,
                            ]),

                        Button::make(__('Delete'))
                            ->icon('bs.trash3')
                            ->confirm(__('Are you sure?'))
                            ->method('remove', [
                                'id' => $item->id,
                            ]),
                    ])),
        ];
    }
}