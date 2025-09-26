<html>
<body>
@inject('service', 'App\Services\_25_\SayHello')
<h1>{{ $service->sayHello($name)  }}</h1>
</body>
</html>
