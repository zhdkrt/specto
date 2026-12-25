<footer class="footer glass glass--footer" id="about">
    <div class="footer-brand">
        <a href="{{ route('home') }}" class="footer-logo">
            <span class="footer-logo-icon"><img src="{{ asset('assets/icons/logo-footer.svg') }}" width="101"
                    height="100" alt=""></span>
            <span class="logo-text">Specto</span>
        </a>
        <p>Современный онлайн-кинотеатр с тысячами фильмов и сериалов. Смотрите в высоком качестве на любом устройстве.
        </p>
    </div>

    <div class="footer-col">
        <h4>Фильмы</h4>
        <a href="{{ route('catalog', ['type' => 'movie', 'sort' => 'new']) }}">Новинки</a>
        <a href="{{ route('missing') }}">Популярное</a>
        <a href="{{ route('missing') }}">Скоро в кино</a>
        <a href="{{ route('catalog', ['type' => 'movie', 'sort' => 'rating']) }}">Топ рейтинга</a>
    </div>
    <div class="footer-col">
        <h4>Сериалы</h4>
        <a href="{{ route('missing') }}">Популярные</a>
        <a href="{{ route('missing') }}">Завершённые</a>
        <a href="{{ route('missing') }}">Новые серии</a>
        <a href="{{ route('missing') }}">Короткометражные</a>
    </div>
    <div class="footer-col">
        <h4>Поддержка</h4>
        <a href="{{ route('missing') }}">Помощь</a>
        <a href="{{ route('missing') }}">FAQ</a>
        <a href="{{ route('missing') }}">Обратная связь</a>
        <a href="{{ route('missing') }}">Сообщить о проблеме</a>
    </div>

    <p class="copyright">Specto 2026</p>
</footer>
