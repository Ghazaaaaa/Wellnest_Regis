<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Visitor Activity Status</title>
</head>
<body>
    @if(session()->has('visitor_name'))
        <h1>Welcome, {{ session('visitor_name') }}!</h1>
        <p>Lorem ipsum dolor sit amet, consectetur adipisicing elit. Provident enim, maiores minima ipsum deserunt quidem minus illo dolore unde rem maxime ipsam. Exercitationem corporis magni nostrum quasi, asperiores voluptatibus? Repellat, tempora architecto et cupiditate impedit ea esse, error blanditiis sint dolore qui nostrum quaerat fugiat assumenda aliquam corrupti adipisci, repellendus rerum nam sequi praesentium mollitia unde. Explicabo ipsum, doloribus aperiam eius eveniet dicta, sunt laborum maxime nulla voluptatem molestias? Omnis minima laboriosam repellat impedit eos quod quidem reiciendis expedita incidunt, hic, distinctio dolorem repudiandae, reprehenderit at. Dolores debitis exercitationem eos temporibus odit beatae? Blanditiis, eveniet obcaecati similique sint corporis harum.</p>
    @else
        <p>Please log in to view your activity status.</p>
    @endif
</body>
</html>
