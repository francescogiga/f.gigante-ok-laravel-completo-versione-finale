<!doctype html>
<html lang="it">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>MovieMania</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
  </head>
  <body class="bg-dark">
    <x-navbar />
    <main>
      {{ $slot }}
    </main>
    <footer class="footer mt-auto py-3 bg-black border-top border-secondary">
      <div class="container text-center">
        <span class="text-secondary small">&copy; {{ date('Y') }} MovieMania. Tutti i diritti riservati.</span>
      </div>
    </footer>
  </body>
</html>
