<?php

namespace App\Filament\Resources;

use App\Filament\Resources\StudentResource\Pages;
use App\Filament\Resources\StudentResource\RelationManagers;
use App\Models\Student;
use Filament\Forms;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\{FileUpload, TextInput, Select};
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Columns\BadgeColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Tables\Filters\SelectFilter;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;
use App\Policies\StudentPolicy;
use function Laravel\Prompts\table;

class StudentResource extends Resource
{
    protected static function getPolicy(): string
{
    return StudentPolicy::class;
}

    protected static ?string $model = Student::class;

    protected static ?string $navigationIcon = 'heroicon-o-rectangle-stack';
protected static ?string $navigationLabel = 'الطلاب';
    protected static ?string $modelLabel = 'طالب';
    protected static ?string $pluralModelLabel = 'الطلاب';
    

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                TextInput::make('name')
                ->label('اسم الطالب')
                ->required()
                ->maxlength(255),
                DatePicker::make('birthdate')
                ->label('تاريخ الميلاد')
                ->required(),
                select::make('gender')
                ->label('الجنس')
                ->options(['male'=>'ذكر','female'=> 'أنثى'])
                ->required(),
                Select::make('classroom_id')
                ->label('الصف')
                ->relationship('classroom', 'name')
                ->required(),
                Select::make('teacher_id')
                ->label('المعلم')
                ->relationship('teacher', 'name')
                ->required(),
                FileUpload::make('image')
                ->label('صورة الطالب')
                ->directory('students')
                ->image()
                ->imageEditor()
                ->required(false)
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                ->label('اسم ')
                ->searchable(),
                TextColumn::make('birthdate')
                ->label('تاريخ الميلاد'),
                TextColumn::make('gender')
                ->label('الجنس')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
        'male' => 'primary',
        'female' => 'pink',
        default => 'gray',
    })
    ->formatStateUsing(fn ($state) => $state === 'male' ? 'ذكر' : 'أنثى'),

            TextColumn::make('classroom.name')->label('الصف'),
            TextColumn::make('teacher.name')->label('المعلم'),
            ImageColumn::make('image')
            ->label('صورة الطالب')->circular()
            
            ])
            ->filters([
                SelectFilter::make('classroom_id')
        ->label('الصف')
        ->relationship('classroom', 'name'), 
            ])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
                Tables\Actions\Action::make('عرض التفاصيل')
                    ->label(' تفاصيل')
                    ->icon('heroicon-o-eye')
                    ->url(fn (Student $record) => route('filament.admin.resources.students.view', ['record' => $record])),
                    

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
            'index' => Pages\ListStudents::route('/'),
            'create' => Pages\CreateStudent::route('/create'),
            'edit' => Pages\EditStudent::route('/{record}/edit'),
            'view' => Pages\ViewStudent::route('/{record}'),
        ];
    }
}
