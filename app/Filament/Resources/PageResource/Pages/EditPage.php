<?php

namespace App\Filament\Resources\PageResource\Pages;

use App\Filament\Resources\PageResource;
use App\Models\Page;
use Filament\Actions;
use Filament\Actions\Action;
use Filament\Actions\ActionGroup;
use Filament\Forms\Components\Actions as ComponentsActions;
use Filament\Resources\Pages\EditRecord;
use Filament\Support\Colors\Color;
use Pboivin\FilamentPeek\Forms\Actions\InlinePreviewAction;
use Pboivin\FilamentPeek\Pages\Actions\PreviewAction;
use Pboivin\FilamentPeek\Pages\Concerns\HasBuilderPreview;
use Pboivin\FilamentPeek\Pages\Concerns\HasPreviewModal;

class EditPage extends EditRecord
{
    protected static string $resource = PageResource::class;

    use HasPreviewModal;
    use HasBuilderPreview;

    //access current record
    public function record(): Page
    {
        return $this->getRecord();
    }

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
            Action::make('Se live')
                ->label('Se live')
                ->icon('heroicon-o-eye')
                ->url(fn() => route('pages.show', ['page' => $this->getRecord()]))
                ->color(Color::Blue)
                ->button(),

        ];
    }

    protected function getBuilderPreviewView(string $builderName): ?string
    {
        return 'pages.preview';
    }

    public static function getBuilderEditorSchema()
    {
        return PageResource::contentBuilderField();
    }

    public function mutateInitialBuilderEditorData(string $builderName, array $editorData): array
    {
        $page = $this->getRecord();


        $editorData['preview_started_at'] = now();
        $editorData['page_id'] = $page->id;
        return $editorData;
    }

    public static function mutateBuilderPreviewData(string $builderName, array $editorData, array $previewData): array
    {

        $previewData['message'] = "This is a preview. It started at {$editorData['preview_started_at']}.";
        $previewData['page_id'] = $editorData['page_id'];
        return $previewData;
    }
}
