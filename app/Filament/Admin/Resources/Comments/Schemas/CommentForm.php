<?php

namespace App\Filament\Admin\Resources\Comments\Schemas;

use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class CommentForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->required(),
                Select::make('post_id')
                    ->relationship('post', 'title')
                    ->searchable()
                    ->required(),
                RichEditor::make('content')
                    ->label('Content')
                    ->required()
                    ->toolbarButtons([
                        'bold', 'italic', 'underline', 'strike', 'link',
                        'bulletList', 'orderedList', 'blockquote', 'codeBlock', 'undo', 'redo',
                    ])
                    ->columnSpanFull(),
                Toggle::make('approved')
                    ->label('Approved')
                    ->default(true),
            ]);
    }
}
