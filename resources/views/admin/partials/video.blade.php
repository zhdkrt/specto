<div class="admin-file">
    <x-admin.icon name="video" />
    <div>
        <strong>{{ $video ? basename($video->file_path) : 'Видео не загружено' }}</strong><span>{{ $video ? \App\Support\Duration::label($video->duration_seconds) : 'Выберите видеофайл для загрузки' }}</span>
    </div>
    @if ($video)
        <x-admin.status :active="$video->isPlayable()" yes="Загружено" no="Файл недоступен" />
    @endif
</div>
<x-admin.field label="{{ $video ? 'Заменить видео' : 'Загрузить видео' }}" name="video" type="file"
    accept="video/mp4,video/webm" />
<x-admin.field label="Длительность, секунд" name="duration_seconds" :value="$video?->duration_seconds" type="number" min="1"
    max="604800" />
<p class="admin-muted">Видео хранится отдельно от публичных изображений. MP4 или WebM, до 4 ГБ. Длительность обязательна
    при загрузке видео; черновик можно сохранить без файла.</p>
