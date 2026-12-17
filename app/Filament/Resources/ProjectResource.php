<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProjectResource\Pages;
use App\Models\Project;
use Filament\Forms;
use Filament\Forms\Components\SpatieMediaLibraryFileUpload;
use Filament\Forms\Form;
use Filament\Forms\Get;
use Filament\Forms\Set;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

/**
 * Products shown on /products and /products/{slug}.
 * Every visible text has an English and an Arabic value (Arabic falls back to English when empty).
 */
class ProjectResource extends Resource
{
    protected static ?string $model = Project::class;

    protected static ?string $navigationIcon = 'heroicon-o-briefcase';

    protected static ?string $navigationGroup = 'Content Management';

    protected static ?string $navigationLabel = 'Projects / Products';

    private const LOCALES = ['en' => 'English', 'ar' => 'العربية'];

    public static function form(Form $form): Form
    {
        return $form->schema([
            Forms\Components\Tabs::make('Project')
                ->persistTabInQueryString()
                ->columnSpanFull()
                ->tabs([
                    Forms\Components\Tabs\Tab::make('General')
                        ->icon('heroicon-o-cog-6-tooth')
                        ->schema(self::generalFields()),
                    ...array_map(
                        fn (string $locale, string $label) => Forms\Components\Tabs\Tab::make($label)
                            ->icon('heroicon-o-language')
                            ->schema(self::contentFields($locale)),
                        array_keys(self::LOCALES), self::LOCALES,
                    ),
                    Forms\Components\Tabs\Tab::make('Feature cards')
                        ->icon('heroicon-o-squares-2x2')
                        ->schema([self::sectionsRepeater()]),
                    Forms\Components\Tabs\Tab::make('Specifications')
                        ->icon('heroicon-o-list-bullet')
                        ->schema([self::specificationsRepeater()]),
                    Forms\Components\Tabs\Tab::make('Media')
                        ->icon('heroicon-o-photo')
                        ->schema(self::mediaFields()),
                ]),
        ]);
    }

    private static function generalFields(): array
    {
        return [
            Forms\Components\Section::make('Page')
                ->schema([
                    Forms\Components\TextInput::make('slug')
                        ->required()
                        ->maxLength(80)
                        ->alphaDash()
                        ->unique(ignoreRecord: true)
                        ->prefix('/products/')
                        ->helperText('Page address. Changing it breaks existing links.'),
                    Forms\Components\TextInput::make('order')
                        ->numeric()
                        ->default(0)
                        ->helperText('Lower numbers appear first'),
                    Forms\Components\Toggle::make('is_active')
                        ->label('Published')
                        ->helperText('Shown on /products and has its own page')
                        ->default(true),
                    Forms\Components\Toggle::make('is_featured')
                        ->label('Show on home page')
                        ->default(false),
                ])->columns(2),
            Forms\Components\Section::make('Links')
                ->schema([
                    Forms\Components\TextInput::make('url')
                        ->label('Website / live demo URL (English)')
                        ->url()
                        ->maxLength(255),
                    Forms\Components\TextInput::make('url_ar')
                        ->label('Website / live demo URL (Arabic)')
                        ->url()
                        ->maxLength(255)
                        ->helperText('Leave empty to use the English URL'),
                    Forms\Components\TextInput::make('github_url')
                        ->label('GitHub URL (not shown on the site)')
                        ->url()
                        ->maxLength(255),
                ])->columns(2),
        ];
    }

    private static function contentFields(string $l): array
    {
        $rtl = $l === 'ar';
        $dir = fn ($field) => $rtl ? $field->extraInputAttributes(['dir' => 'rtl']) : $field;
        $fallback = $rtl ? 'Leave empty to use the English text.' : null;

        return [
            Forms\Components\Section::make('Hero')
                ->description($fallback)
                ->schema([
                    $dir(Forms\Components\TextInput::make("name.$l")
                        ->label('Name')
                        ->required(! $rtl)
                        ->maxLength(120)
                        ->live(onBlur: true)
                        ->afterStateUpdated(function (?string $state, Get $get, Set $set, string $operation) use ($rtl) {
                            if (! $rtl && $operation === 'create' && blank($get('slug'))) {
                                $set('slug', Str::slug($state));
                            }
                        })),
                    $dir(Forms\Components\TextInput::make("badge.$l")
                        ->label('Badge')
                        ->maxLength(60)
                        ->placeholder($rtl ? 'منتج مميّز' : 'Featured product')
                        ->helperText('Small label before the category')),
                    $dir(Forms\Components\TextInput::make("category.$l")
                        ->label('Category')
                        ->maxLength(80)
                        ->placeholder($rtl ? 'تقنيات اللياقة البدنية' : 'Fitness technology')),
                    $dir(Forms\Components\TextInput::make("tags.$l")
                        ->label('Tags line')
                        ->maxLength(160)
                        ->placeholder('Gym management SaaS  /  Fitness marketplace')),
                    $dir(Forms\Components\Textarea::make("tagline.$l")
                        ->label('Short description')
                        ->rows(2)
                        ->maxLength(300)
                        ->required(! $rtl)
                        ->helperText('One sentence. Shown on cards and under the page title.')
                        ->columnSpanFull()),
                ])->columns(2),

            Forms\Components\Section::make('Overview')
                ->schema([
                    $dir(Forms\Components\RichEditor::make("description.$l")
                        ->label('Full description')
                        ->toolbarButtons(['bold', 'italic', 'bulletList', 'orderedList', 'link', 'h2', 'h3', 'undo', 'redo'])
                        ->columnSpanFull()),
                ]),

            Forms\Components\Section::make('Buttons')
                ->schema([
                    $dir(Forms\Components\TextInput::make("url_label.$l")
                        ->label('Website button')
                        ->maxLength(60)
                        ->placeholder($rtl ? 'زر الموقع' : 'Visit website')),
                    $dir(Forms\Components\TextInput::make("cta_label.$l")
                        ->label('Contact button')
                        ->maxLength(60)
                        ->placeholder($rtl ? 'ابنِ منتجًا مشابهًا' : 'Build something similar')),
                ])->columns(2),

            Forms\Components\Section::make('Story section')
                ->description('Light section near the end of the page. Hidden when the title is empty.')
                ->collapsible()
                ->schema([
                    $dir(Forms\Components\TextInput::make("why_eyebrow.$l")->label('Eyebrow')->maxLength(60)
                        ->placeholder($rtl ? 'لماذا بنيناه' : 'Why we built it')),
                    $dir(Forms\Components\TextInput::make("why_title.$l")->label('Title')->maxLength(120)),
                    $dir(Forms\Components\Textarea::make("why_body.$l")->label('Text')->rows(5)
                        ->helperText('Separate paragraphs with an empty line.')
                        ->columnSpanFull()),
                ])->columns(2),

            Forms\Components\Section::make('SEO')
                ->collapsible()
                ->collapsed()
                ->schema([
                    $dir(Forms\Components\TextInput::make("meta_title.$l")->label('Page title')->maxLength(70)
                        ->helperText('Default: name — category | Pyraven')),
                    $dir(Forms\Components\Textarea::make("meta_description.$l")->label('Meta description')->rows(2)->maxLength(170)
                        ->helperText('Default: the short description')),
                ]),
        ];
    }

    private static function sectionsRepeater(): Forms\Components\Repeater
    {
        $pair = fn (string $name, string $label, string $type = 'text') => collect(self::LOCALES)->map(function ($lang, $l) use ($name, $label, $type) {
            $field = match ($type) {
                'textarea' => Forms\Components\Textarea::make("$name.$l")->rows(3),
                'tags' => Forms\Components\TagsInput::make("$name.$l")->placeholder('Type a point and press Enter')->reorderable(),
                default => Forms\Components\TextInput::make("$name.$l")->maxLength(120),
            };

            return $field->label("$label ($lang)")->extraInputAttributes($l === 'ar' ? ['dir' => 'rtl'] : []);
        })->values()->all();

        return Forms\Components\Repeater::make('sections')
            ->label('Feature cards')
            ->helperText('Cards shown on the product page, e.g. "For gym owners" / "For gym-goers".')
            ->schema([
                Forms\Components\Grid::make(2)->schema([
                    ...$pair('label', 'Label'),
                    ...$pair('title', 'Title'),
                    ...$pair('text', 'Text', 'textarea'),
                    ...$pair('points', 'Bullet points', 'tags'),
                ]),
            ])
            ->itemLabel(fn (array $state) => $state['title']['en'] ?? null)
            ->collapsible()
            ->cloneable()
            ->reorderableWithButtons()
            ->addActionLabel('Add card')
            ->defaultItems(0);
    }

    private static function specificationsRepeater(): Forms\Components\Repeater
    {
        return Forms\Components\Repeater::make('specifications')
            ->label('Specifications')
            ->helperText('Key facts shown at the top of the product page, in this order.')
            ->schema([
                Forms\Components\TextInput::make('key.en')->label('Property')->required()->maxLength(60),
                Forms\Components\TextInput::make('value.en')->label('Value')->required()->maxLength(160),
                Forms\Components\TextInput::make('key.ar')->label('الخاصية')->maxLength(60)->extraInputAttributes(['dir' => 'rtl']),
                Forms\Components\TextInput::make('value.ar')->label('القيمة')->maxLength(160)->extraInputAttributes(['dir' => 'rtl']),
            ])
            ->columns(4)
            ->itemLabel(fn (array $state) => $state['key']['en'] ?? null)
            ->reorderableWithButtons()
            ->addActionLabel('Add specification')
            ->defaultItems(0);
    }

    private static function mediaFields(): array
    {
        return [
            Forms\Components\Section::make('Images')
                ->schema([
                    SpatieMediaLibraryFileUpload::make('logo')
                        ->label('Logo')
                        ->collection(Project::LOGO)
                        ->image()
                        ->maxSize(4096)
                        ->helperText('Square, transparent PNG or SVG'),
                    SpatieMediaLibraryFileUpload::make('cover')
                        ->label('Cover image')
                        ->collection(Project::COVER)
                        ->image()
                        ->maxSize(10240)
                        ->helperText('Shown in the product card and at the top of the page. Without one, Gymivida keeps its illustration and other products show their logo.'),
                    SpatieMediaLibraryFileUpload::make('project_media')
                        ->label('Gallery')
                        ->collection(Project::GALLERY)
                        ->multiple()
                        ->reorderable()
                        ->maxFiles(20)
                        ->maxSize(10240)
                        ->acceptedFileTypes(['image/*', 'video/mp4', 'video/webm'])
                        ->helperText('Screenshots in display order (max 10 MB each). Resized WebP copies are generated automatically.')
                        ->columnSpanFull(),
                ])->columns(2),
        ];
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\SpatieMediaLibraryImageColumn::make('logo')
                    ->collection(Project::LOGO)
                    ->circular(),
                Tables\Columns\TextColumn::make('name.en')
                    ->label('Name')
                    ->weight('bold')
                    ->description(fn (Project $record) => $record->t('category', 'en'))
                    ->searchable(query: fn (Builder $query, string $search) => $query
                        ->where('name->en', 'like', "%$search%")
                        ->orWhere('name->ar', 'like', "%$search%")
                        ->orWhere('slug', 'like', "%$search%")),
                Tables\Columns\TextColumn::make('name.ar')
                    ->label('الاسم')
                    ->placeholder('—')
                    ->toggleable(),
                Tables\Columns\TextColumn::make('slug')
                    ->prefix('/products/')
                    ->color('gray')
                    ->toggleable(),
                Tables\Columns\IconColumn::make('is_active')
                    ->label('Published')
                    ->boolean(),
                Tables\Columns\ToggleColumn::make('is_featured')
                    ->label('Home page'),
                Tables\Columns\TextColumn::make('order')
                    ->numeric()
                    ->sortable()
                    ->toggleable(),
                Tables\Columns\TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->defaultSort('order', 'asc')
            ->filters([
                Tables\Filters\TernaryFilter::make('is_active')
                    ->label('Published')
                    ->placeholder('All projects')
                    ->trueLabel('Published only')
                    ->falseLabel('Hidden only'),
            ])
            ->actions([
                Tables\Actions\Action::make('open')
                    ->label('Open page')
                    ->icon('heroicon-o-arrow-top-right-on-square')
                    ->url(fn (Project $record) => $record->is_active ? route('products.show', $record) : null, shouldOpenInNewTab: true)
                    ->visible(fn (Project $record) => $record->is_active),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->reorderable('order');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProjects::route('/'),
            'create' => Pages\CreateProject::route('/create'),
            'view' => Pages\ViewProject::route('/{record}'),
            'edit' => Pages\EditProject::route('/{record}/edit'),
        ];
    }
}
