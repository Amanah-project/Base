# Amanah — Base

Krótki opis
- Wspólna baza kodu / pakiet z helperami i klasami używanymi przez inne moduły projektu.

Szybki start
1. `composer install` aby zainstalować zależności.
2. Przejrzyj `src/` żeby znaleźć dostępne klasy i helpery.

Włączenie lokalnie jako pakiet
- Możesz dodać to repo jako `path` repository w `composer.json` aplikacji, np.:

```
"repositories": [
  {"type": "path", "url": "../Base"}
]
```

i następnie w `require` użyć nazwy pakietu.

Uwaga
- To repozytorium zawiera współdzielone biblioteki — testuj zmiany ostrożnie.
