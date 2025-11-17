<?php

namespace App\Filament\Admin\Resources\Posts\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class PostForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->required(),
                TextInput::make('title')
                    ->required(),
                RichEditor::make('content')
                    ->label('Content')
                    ->required()
                    ->toolbarButtons([
                        'bold', 'italic', 'underline', 'strike', 'link',
                        'blockquote', 'codeBlock', 'h1', 'h2', 'h3',
                        'bulletList', 'orderedList', 'horizontalRule', 'undo', 'redo',
                    ])
                    ->columnSpanFull(),
                Toggle::make('is_published')
                    ->label('Published')
                    ->default(true),
                DateTimePicker::make('published_at')
                    ->seconds(false)
                    ->native(false)
                    ->default(fn () => now()),
                FileUpload::make('thumbnail_path')
                    ->label('Thumbnail')
                    ->directory('posts')
                    ->disk('public')
                    ->visibility('public')
                    ->image()
                    ->imageEditor()
                    ->openable()
                    ->downloadable(),
            ]);
    }
}
