<?php

namespace App\Filament\Resources\Drivers\Schemas;

use App\Models\User;
use App\Models\Vehicle;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class DriverForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->label('User')
                    ->relationship(
                        'user',
                        'name',
                        fn($query) => $query->where('is_active', true)
                            ->whereDoesntHave('driver')
                    )
                    ->required()
                    ->searchable()
                    ->preload()
                    ->helperText('Pilih user yang akan dijadikan driver')
                    ->placeholder('Pilih user')
                    ->columnSpan(1),

                Select::make('default_vehicle_id')
                    ->label('Kendaraan Default')
                    ->relationship(
                        'defaultVehicle',
                        'plate_number',
                        fn($query) => $query->where('status', 'available')
                    )
                    ->searchable()
                    ->preload()
                    ->helperText('Kendaraan yang biasa digunakan (opsional)')
                    ->placeholder('Pilih kendaraan')
                    ->columnSpan(1),

                TextInput::make('license_number')
                    ->label('Nomor SIM')
                    ->required()
                    ->maxLength(50)
                    ->unique(ignoreRecord: true)
                    ->placeholder('Contoh: 1234567890123')
                    ->helperText('Nomor SIM A atau B1')
                    ->columnSpan(1),

                DatePicker::make('license_expiry')
                    ->label('Tanggal Kadaluarsa SIM')
                    ->required()
                    ->after('today')
                    ->native(false)
                    ->displayFormat('d M Y')
                    ->helperText('Pastikan SIM masih berlaku')
                    ->placeholder('Pilih tanggal')
                    ->columnSpan(1),
            ])
            ->columns(2);
    }
}
