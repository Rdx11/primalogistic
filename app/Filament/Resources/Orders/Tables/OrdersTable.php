<?php

namespace App\Filament\Resources\Orders\Tables;

use App\Enums\DocumentType;
use App\Enums\OrderStatus;
use App\Models\Driver;
use App\Models\Vehicle;
use App\Services\DocumentService;
use App\Services\OrderAssignmentService;
use App\Services\OrderService;
use App\Services\OrderStatusService;
use Filament\Actions\Action;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ForceDeleteBulkAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Actions\ViewAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;

class OrdersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('order_code')
                    ->label('Kode Order')
                    ->searchable()
                    ->sortable()
                    ->copyable()
                    ->copyMessage('Kode order berhasil disalin')
                    ->fontFamily('mono')
                    ->weight('semibold'),

                TextColumn::make('client.company_name')
                    ->label('Klien')
                    ->searchable()
                    ->sortable()
                    ->limit(30)
                    ->tooltip(fn($record) => $record->client->company_name),

                TextColumn::make('materialType.name')
                    ->label('Material')
                    ->searchable()
                    ->sortable()
                    ->badge()
                    ->color('gray'),

                TextColumn::make('route')
                    ->label('Rute')
                    ->formatStateUsing(function ($record) {
                        $origin = str($record->origin_address)->limit(20, '...');
                        $destination = str($record->destination_address)->limit(20, '...');
                        $route = "{$origin} → {$destination}";
                        $weight = "Berat: " . number_format($record->weight_kg, 2) . " Kg";
                        return $route . "\n" . $weight;
                    })
                    ->wrap()
                    ->searchable(['origin_address', 'destination_address']),

                TextColumn::make('weight_kg')
                    ->label('Berat')
                    ->numeric(decimalPlaces: 2)
                    ->sortable()
                    ->suffix(' Kg')
                    ->alignEnd(),

                TextColumn::make('status')
                    ->label('Status')
                    ->badge()
                    ->sortable(),

                IconColumn::make('is_overdue')
                    ->label('Terlambat')
                    ->boolean()
                    ->trueIcon('heroicon-m-exclamation-triangle')
                    ->falseIcon('heroicon-m-check-circle')
                    ->trueColor('danger')
                    ->falseColor('success')
                    ->tooltip(fn($record) => $record->is_overdue ? 'Order terlambat dari jadwal' : 'Sesuai jadwal'),

                TextColumn::make('scheduled_at')
                    ->label('Jadwal')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->formatStateUsing(fn($record) => $record->scheduled_at->format('d M Y, H:i') 
                        . ($record->delivered_at ? "\nTerkirim: " . $record->delivered_at->format('d M Y, H:i') : '')
                    )
                    ->wrap(),

                TextColumn::make('activeAssignment.driver.user.name')
                    ->label('Driver')
                    ->default('Belum Ditugaskan')
                    ->icon('heroicon-m-user')
                    ->color(fn($state) => $state === 'Belum Ditugaskan' ? 'gray' : 'primary'),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('updated_at')
                    ->label('Diubah')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),

                TextColumn::make('deleted_at')
                    ->label('Dihapus')
                    ->dateTime('d M Y, H:i')
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                SelectFilter::make('status')
                    ->label('Status')
                    ->options(OrderStatus::class)
                    ->native(false)
                    ->multiple()
                    ->placeholder('Semua Status'),

                SelectFilter::make('client_id')
                    ->label('Klien')
                    ->relationship('client', 'company_name')
                    ->searchable()
                    ->preload()
                    ->native(false)
                    ->placeholder('Semua Klien'),

                Filter::make('overdue')
                    ->label('Terlambat')
                    ->query(fn(Builder $query) => $query->where(function ($q) {
                        $q->whereNotIn('status', [OrderStatus::DELIVERED->value, OrderStatus::CANCELLED->value])
                          ->where('scheduled_at', '<', now());
                    }))
                    ->toggle(),

                Filter::make('has_assignment')
                    ->label('Sudah Ditugaskan')
                    ->query(fn(Builder $query) => $query->whereHas('activeAssignment'))
                    ->toggle(),

                Filter::make('no_assignment')
                    ->label('Belum Ditugaskan')
                    ->query(fn(Builder $query) => $query->whereDoesntHave('activeAssignment'))
                    ->toggle(),

                Filter::make('scheduled_date')
                    ->label('Rentang Jadwal')
                    ->form([
                        \Filament\Forms\Components\DatePicker::make('from')
                            ->label('Dari Tanggal')
                            ->native(false),
                        \Filament\Forms\Components\DatePicker::make('until')
                            ->label('Sampai Tanggal')
                            ->native(false),
                    ])
                    ->query(function (Builder $query, array $data): Builder {
                        return $query
                            ->when(
                                $data['from'],
                                fn(Builder $query, $date): Builder => $query->whereDate('scheduled_at', '>=', $date),
                            )
                            ->when(
                                $data['until'],
                                fn(Builder $query, $date): Builder => $query->whereDate('scheduled_at', '<=', $date),
                            );
                    }),

                TrashedFilter::make(),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
                
                // Assign Driver Action
                Action::make('assign_driver')
                    ->label('Assign Driver')
                    ->icon('heroicon-m-user-plus')
                    ->color('primary')
                    ->visible(fn($record) => !$record->activeAssignment && 
                        in_array($record->status, [OrderStatus::CONFIRMED, OrderStatus::ASSIGNED]) &&
                        auth()->user()->can('assignDriver', $record))
                    ->form([
                        Select::make('driver_id')
                            ->label('Driver')
                            ->required()
                            ->searchable()
                            ->options(function () {
                                $assignmentService = app(OrderAssignmentService::class);
                                $drivers = $assignmentService->getAvailableDrivers();
                                return $drivers->mapWithKeys(fn($driver) => [
                                    $driver->id => $driver->user->name . ' - ' . $driver->license_number
                                ]);
                            })
                            ->native(false),
                        
                        Select::make('vehicle_id')
                            ->label('Kendaraan')
                            ->required()
                            ->searchable()
                            ->options(function () {
                                $assignmentService = app(OrderAssignmentService::class);
                                $vehicles = $assignmentService->getAvailableVehicles();
                                return $vehicles->mapWithKeys(fn($vehicle) => [
                                    $vehicle->id => $vehicle->plate_number . ' - ' . $vehicle->type->label()
                                ]);
                            })
                            ->native(false),
                        
                        DateTimePicker::make('estimated_arrival')
                            ->label('Estimasi Tiba')
                            ->native(false)
                            ->minDate(now())
                            ->seconds(false),
                        
                        Textarea::make('notes')
                            ->label('Catatan')
                            ->rows(3)
                            ->maxLength(500),
                    ])
                    ->action(function ($record, array $data) {
                        try {
                            $assignmentService = app(OrderAssignmentService::class);
                            $driver = Driver::findOrFail($data['driver_id']);
                            $vehicle = Vehicle::findOrFail($data['vehicle_id']);
                            
                            $assignmentService->assignDriver(
                                $record,
                                $driver,
                                $vehicle,
                                isset($data['estimated_arrival']) ? new \DateTime($data['estimated_arrival']) : null,
                                $data['notes'] ?? null
                            );
                            
                            Notification::make()
                                ->success()
                                ->title('Driver berhasil ditugaskan')
                                ->body("Driver {$driver->user->name} telah ditugaskan untuk order {$record->order_code}")
                                ->send();
                        } catch (\Exception $e) {
                            Notification::make()
                                ->danger()
                                ->title('Gagal menugaskan driver')
                                ->body($e->getMessage())
                                ->send();
                        }
                    }),
                
                // Update Status Action
                Action::make('update_status')
                    ->label('Update Status')
                    ->icon('heroicon-m-arrow-path')
                    ->color('warning')
                    ->visible(fn($record) => !in_array($record->status, [OrderStatus::DELIVERED, OrderStatus::CANCELLED]) &&
                        auth()->user()->can('updateStatus', $record))
                    ->form(function ($record) {
                        $statusService = app(OrderStatusService::class);
                        $nextStatuses = $statusService->getStatusTransitionOptions($record->status);
                        
                        if (empty($nextStatuses)) {
                            return [];
                        }
                        
                        return [
                            Select::make('new_status')
                                ->label('Status Baru')
                                ->required()
                                ->options($nextStatuses)
                                ->native(false),
                            
                            Textarea::make('notes')
                                ->label('Catatan')
                                ->rows(3)
                                ->maxLength(500),
                        ];
                    })
                    ->action(function ($record, array $data) {
                        try {
                            $statusService = app(OrderStatusService::class);
                            $newStatus = OrderStatus::from($data['new_status']);
                            
                            $statusService->updateStatus(
                                $record,
                                $newStatus,
                                $data['notes'] ?? null
                            );
                            
                            Notification::make()
                                ->success()
                                ->title('Status berhasil diubah')
                                ->body("Status order {$record->order_code} diubah menjadi {$newStatus->label()}")
                                ->send();
                        } catch (\Exception $e) {
                            Notification::make()
                                ->danger()
                                ->title('Gagal mengubah status')
                                ->body($e->getMessage())
                                ->send();
                        }
                    }),
                
                // Cancel Order Action
                Action::make('cancel_order')
                    ->label('Batalkan Order')
                    ->icon('heroicon-m-x-circle')
                    ->color('danger')
                    ->visible(fn($record) => !in_array($record->status, [OrderStatus::DELIVERED, OrderStatus::CANCELLED]) &&
                        auth()->user()->can('cancel', $record))
                    ->requiresConfirmation()
                    ->modalHeading('Batalkan Order')
                    ->modalDescription('Apakah Anda yakin ingin membatalkan order ini? Tindakan ini tidak dapat dibatalkan.')
                    ->modalSubmitActionLabel('Ya, Batalkan')
                    ->form([
                        Textarea::make('reason')
                            ->label('Alasan Pembatalan')
                            ->required()
                            ->rows(3)
                            ->maxLength(500)
                            ->placeholder('Jelaskan alasan pembatalan order ini...'),
                    ])
                    ->action(function ($record, array $data) {
                        try {
                            $orderService = app(OrderService::class);
                            $orderService->cancelOrder($record, $data['reason']);
                            
                            Notification::make()
                                ->success()
                                ->title('Order berhasil dibatalkan')
                                ->body("Order {$record->order_code} telah dibatalkan")
                                ->send();
                        } catch (\Exception $e) {
                            Notification::make()
                                ->danger()
                                ->title('Gagal membatalkan order')
                                ->body($e->getMessage())
                                ->send();
                        }
                    }),
                
                // Upload Document Action
                Action::make('upload_document')
                    ->label('Upload Dokumen')
                    ->icon('heroicon-m-document-plus')
                    ->color('success')
                    ->visible(fn($record) => auth()->user()->can('uploadDocument', $record))
                    ->form([
                        Select::make('type')
                            ->label('Tipe Dokumen')
                            ->options(DocumentType::class)
                            ->required()
                            ->native(false)
                            ->helperText('Pilih jenis dokumen yang akan diupload'),
                        
                        TextInput::make('document_number')
                            ->label('Nomor Dokumen')
                            ->maxLength(100)
                            ->placeholder('Akan digenerate otomatis jika kosong')
                            ->helperText('Biarkan kosong untuk generate otomatis'),
                        
                        DatePicker::make('issued_at')
                            ->label('Tanggal Terbit')
                            ->required()
                            ->native(false)
                            ->default(now())
                            ->maxDate(now()->addDays(7))
                            ->displayFormat('d/m/Y'),
                        
                        FileUpload::make('file')
                            ->label('File Dokumen')
                            ->required()
                            ->acceptedFileTypes(['application/pdf', 'image/jpeg', 'image/jpg', 'image/png'])
                            ->maxSize(5120) // 5MB
                            ->helperText('Format: PDF, JPG, PNG. Maksimal 5MB'),
                        
                        Textarea::make('notes')
                            ->label('Catatan')
                            ->rows(3)
                            ->maxLength(500)
                            ->placeholder('Catatan tambahan tentang dokumen ini (opsional)'),
                    ])
                    ->action(function ($record, array $data) {
                        try {
                            $documentService = app(DocumentService::class);
                            
                            // Get uploaded file
                            $file = null;
                            if (isset($data['file'])) {
                                $tempPath = is_array($data['file']) ? $data['file'][0] : $data['file'];
                                if ($tempPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($tempPath)) {
                                    $file = new \Illuminate\Http\UploadedFile(
                                        \Illuminate\Support\Facades\Storage::disk('public')->path($tempPath),
                                        basename($tempPath),
                                        \Illuminate\Support\Facades\Storage::disk('public')->mimeType($tempPath),
                                        null,
                                        true
                                    );
                                }
                            }
                            
                            $documentData = [
                                'order_id' => $record->id,
                                'type' => $data['type'],
                                'document_number' => $data['document_number'] ?? null,
                                'issued_at' => $data['issued_at'],
                                'notes' => $data['notes'] ?? null,
                            ];
                            
                            $document = $documentService->createDocument($documentData, $file);
                            
                            Notification::make()
                                ->success()
                                ->title('Dokumen berhasil diupload')
                                ->body("Dokumen {$document->document_number} untuk order {$record->order_code} telah diupload")
                                ->send();
                        } catch (\Exception $e) {
                            Notification::make()
                                ->danger()
                                ->title('Gagal mengupload dokumen')
                                ->body($e->getMessage())
                                ->send();
                        }
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                    ForceDeleteBulkAction::make(),
                    RestoreBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc')
            ->emptyStateHeading('Belum ada order')
            ->emptyStateDescription('Order baru yang dibuat akan muncul di sini.')
            ->emptyStateIcon('heroicon-o-shopping-cart');
    }
}
