<?php

namespace App\Filament\Admin\Resources\Comments\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class CommentsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('Commenter')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('post.title')
                    ->label('Post')
                    ->sortable()
                    ->searchable()
                    ->limit(30),
                TextColumn::make('content')
                    ->limit(50)
                    ->searchable(),
                IconColumn::make('approved')
                    ->boolean(),
                TextColumn::make('createdByUser.email')
                    ->label('Created By')
                    ->sortable()
                    ->default('—')
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('updatedByUser.email')
                    ->label('Updated By')
                    ->sortable()
                    ->default('—')
                    ->toggleable(isToggledHiddenByDefault: false),
                TextColumn::make('deletedByUser.email')
                    ->label('Deleted By')
                    ->sortable()
                    ->default('—')
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('deleted_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
