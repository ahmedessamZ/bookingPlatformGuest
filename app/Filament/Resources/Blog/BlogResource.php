<?php

namespace App\Filament\Resources\Blog;

use App\Filament\Resources\Blog\BlogResource\Pages;
use App\Models\Blog;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Str;
use FilamentTiptapEditor\TiptapEditor;

class BlogResource extends Resource
{
    protected static ?string $model = Blog::class;

    protected static ?string $navigationGroup = 'Blog';

    protected static ?string $label = 'Articles';

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([

                Forms\Components\Section::make()->schema([

                    Forms\Components\TextInput::make('title_ar')
                        ->required()
                        ->maxLength(255)
                        ->columnSpan(1),

                    Forms\Components\TextInput::make('title_en')
                        ->required()
                        ->maxLength(255)
                        ->columnSpan(1)
                        ->live()
                        ->afterStateUpdated(function (string $state, Forms\Set $set, $context) {
                            if ($context === 'create') {
                                $set('slug', Str::slug($state));
                            }
                        }),

                    Forms\Components\TextInput::make('slug')
                        ->required()
                        ->maxLength(255)
                        ->unique(ignoreRecord: true)
                        ->columnSpanFull()
                        ->helperText('Warning: Changing the slug will break any existing links to this article.')
                        ->prefix(url('/blog/') . '/')
                        ->hint('URL Preview')
                        ->hintColor('gray'),

                    Forms\Components\Select::make('status')
                        ->boolean()
                        ->options([
                            '1' => 'Active',
                            '0' => 'Inactive'
                        ])
                        ->default(true)->required()->columnSpanFull(),

                    Forms\Components\Select::make('author_id')
                        ->label('Author')
                        ->relationship('author', 'name_en', function ($query) {
                            return $query->active();
                        })
                        ->required()
                        ->preload()
                        ->searchable()
                        ->columnSpanFull(),

                    TiptapEditor::make('content_ar')->disableBubbleMenus()->columnSpanFull(),
                    TiptapEditor::make('content_en')->disableBubbleMenus()->columnSpanFull(),

                    Forms\Components\SpatieMediaLibraryFileUpload::make('image')
                        ->collection('image')->required()
                        ->disk(config('filesystems.default'))
                        ->label('Image')->columnSpan(2),

                    Forms\Components\SpatieMediaLibraryFileUpload::make('wide_image')
                        ->collection('wide_image')->required()
                        ->disk(config('filesystems.default'))
                        ->label('Wide Image')->columnSpan(2)
                ])->columnSpan(2)->columns(2)

            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([

                Tables\Columns\SpatieMediaLibraryImageColumn::make('image')
                    ->collection('image')
                    ->disk(config('filesystems.default'))
                    ->label('Image')
                    ->height(50)
                    ->width(50),

                Tables\Columns\TextColumn::make('title_en')
                    ->searchable()
                    ->sortable()
                    ->limit(40),

                Tables\Columns\ToggleColumn::make('status')
                    ->label('Active')
                    ->onColor('success')
                    ->offColor('danger'),

                Tables\Columns\ToggleColumn::make('is_cover')
                    ->label('Cover')
                    ->onColor('success')
                    ->offColor('danger'),

                Tables\Columns\ToggleColumn::make('is_popular')
                    ->label('Popular')
                    ->onColor('success')
                    ->offColor('danger'),

            ])->defaultSort('created_at', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->label('Status')
                    ->options([
                        '1' => 'Active',
                        '0' => 'Inactive',
                    ]),
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\Action::make('visit')
                    ->label('Visit Article')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn(Blog $record): string => url("/blog/{$record->slug}"))
                    ->openUrlInNewTab()
                    ->color('success'),

            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBlogs::route('/'),
            'create' => Pages\CreateBlog::route('/create'),
            'edit' => Pages\EditBlog::route('/{record}/edit'),
        ];
    }
}
