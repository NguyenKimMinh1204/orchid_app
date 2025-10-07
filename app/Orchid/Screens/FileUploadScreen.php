<?php
namespace App\Orchid\Screens;

use Orchid\Screen\Screen;
use Orchid\Screen\Fields\Input;
use Orchid\Screen\Fields\Upload;
use Orchid\Support\Facades\Layout;
use Illuminate\Http\Request;

class FileUploadScreen extends Screen
{
    public function name(): ?string
    {
        return 'Upload File';
    }

    public function commandBar(): iterable
    {
        return [
            Button::make('Save')
                ->method('save')
        ];
    }

    public function layout(): iterable
    {
        return [
            Layout::block([
                Upload::make('file')
                    ->title('Chọn file để upload')
                    ->acceptedFiles('application/pdf,application/msword,application/vnd.openxmlformats-officedocument.wordprocessingml.document')
                    ->maxFiles(1),
                
                Input::make('description')
                    ->title('Mô tả')
                    ->placeholder('Nhập mô tả cho file'),
            ])->title('Thông tin file'),
        ];
    }

    public function save(Request $request)
    {
        $request->validate([
            'file' => 'required|file|max:2048', // Kiểm tra file
        ]);

        $path = $request->file('file')->store('uploads', 'public');

        // Thêm logic lưu thông tin vào cơ sở dữ liệu nếu cần
        // Ví dụ: File::create([...]);
    }
}
