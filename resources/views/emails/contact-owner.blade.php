<h1>Новое обращение с сайта</h1>

<p><strong>Имя:</strong> {{ $contactRequest->name }}</p>
<p><strong>Телефон:</strong> {{ $contactRequest->phone }}</p>
<p><strong>Email:</strong> {{ $contactRequest->email }}</p>
<p><strong>Категория:</strong> {{ $contactRequest->category }}</p>
<p><strong>Тональность:</strong> {{ $contactRequest->sentiment }}</p>
<p><strong>AI доступен:</strong> {{ $contactRequest->ai_available ? 'да' : 'нет' }}</p>

<h2>Комментарий</h2>
<p>{{ $contactRequest->comment }}</p>

<h2>Автоответ пользователю</h2>
<p>{{ $contactRequest->auto_reply }}</p>
