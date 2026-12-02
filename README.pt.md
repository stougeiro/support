[English](README.md) | [Português](README.pt.md)

![PHP](https://img.shields.io/badge/PHP-%20^8.3-777BB4)
![PHPStan-Level](https://img.shields.io/badge/PHPStan-Level%209-224488)
![Pest-php](https://img.shields.io/badge/Tests-Passed-019733)
![License](https://img.shields.io/badge/License-MIT-777)

# Support

Uma coleção leve de utilitários que oferece blocos pequenos, previsíveis e
fortemente tipados para aplicações PHP. Cada helper tem uma responsabilidade
única, com operações seguras e consistentes para arrays, strings, arquivos,
diretórios, datas e muito mais.


## ✨ Recursos

- **Helpers minimalistas**
  Classes pequenas e focadas que resolvem problemas comuns sem adicionar
  complexidade.

- **Tipagem forte**
  Totalmente compatível com PHPStan nível 9, garantindo máxima integridade na
  análise estática.

- **API consistente**
  Métodos estáticos, nomes claros e comportamento previsível.

- **Sem dependências**
  Utilitários em PHP puro — rápidos, portáveis e agnósticos de framework.

- **Orientado à segurança**
  Tratamento cuidadoso de strings, caminhos, arquivos e valores sensíveis.


## 📦 Instalação

Instale via Composer:

```bash
composer require stougeiro/support
```


## Classes disponíveis

### Arr

Manipulação de arrays: wrapping seguro, flattening, notação de pontos e
polyfills para funções do PHP 8.4/8.5.

| Método | Descrição |
|---|---|
| `empty()` | Verifica se o array está vazio |
| `kshift()` | Remove e retorna o primeiro elemento (fila) |
| `kpop()` | Remove e retorna o último elemento (pilha) |
| `grab()` | Remove e retorna um valor pela chave |
| `wrap()` | Envolve um valor em array (null -> array vazio) |
| `keysExists()` | Verifica se todas as chaves existem |
| `only()` | Retorna um novo array apenas com as chaves indicadas |
| `except()` | Retorna um novo array sem as chaves indicadas |
| `flatten()` | Achata um array aninhado em uma dimensão |
| `any()` | Polyfill para `array_any()` (PHP 8.4) |
| `all()` | Polyfill para `array_all()` (PHP 8.4) |
| `find()` | Polyfill para `array_find()` (PHP 8.4) |
| `findKey()` | Polyfill para `array_find_key()` (PHP 8.4) |
| `first()` | Polyfill para `array_first()` (PHP 8.5) |
| `last()` | Polyfill para `array_last()` (PHP 8.5) |
| `dot()` | Converte um array aninhado em notação de pontos |
| `undot()` | Converte notação de pontos em array aninhado |
| `random()` | Retorna N pares chave => valor aleatórios |

```php
use STDW\Support\Arr;

Arr::dot(['a' => ['b' => ['c' => 1]]]);
// ['a.b.c' => 1]

Arr::undot(['a.b.c' => 1]);
// ['a' => ['b' => ['c' => 1]]]

Arr::only(['a' => 1, 'b' => 2, 'c' => 3], ['a', 'c']);
// ['a' => 1, 'c' => 3]
```


### Base64

Codificação e decodificação Base64 URL-safe conforme a RFC 4648 seção 5.

| Método | Descrição |
|---|---|
| `encode()` | Codifica uma string em Base64 URL-safe |
| `decode()` | Decodifica uma string Base64 URL-safe |

```php
use STDW\Support\Base64;

$encoded = Base64::encode('hello world');
// 'aGVsbG8gd29ybGQ' (sem +, / ou =)

Base64::decode($encoded);
// 'hello world'
```


### Date

Validação, conversão, diferença e tempo relativo de datas.

| Método | Descrição |
|---|---|
| `isValidDate()` | Valida uma data no formato Y-m-d |
| `isValidTime()` | Valida um horário HH:MM ou HH:MM:SS |
| `isValidDateTime()` | Valida uma data e hora |
| `convert()` | Converte uma data de um formato para outro |
| `diff()` | Retorna a diferença entre duas datas em valores inteiros |
| `withTimezone()` | Executa um callback com um timezone e depois restaura |
| `ago()` | Retorna tempo relativo legível para datas passadas |
| `fromNow()` | Retorna tempo relativo legível para datas futuras |

```php
use STDW\Support\Date;

Date::isValidDate('2025-03-15');
// true

Date::convert('15/03/2025', 'd/m/Y', 'Y-m-d');
// '2025-03-15'

Date::ago('2025-01-01');
// '2 months ago'

Date::fromNow('2025-06-01');
// 'in 3 months'
```


### FileSystem

Operações de arquivos e diretórios: tamanho, cópia, criação, glob e MIME.

| Método | Descrição |
|---|---|
| `absolute()` | Normaliza um caminho para forma absoluta sem tocar no filesystem |
| `size()` | Retorna o tamanho de arquivo ou diretório em bytes |
| `unit()` | Converte bytes em string legível (KB, MB, GB, TB) |
| `mkdir()` | Cria diretórios recursivamente |
| `rrmdir()` | Remove um diretório e todo o conteúdo recursivamente |
| `copy()` | Copia arquivo ou diretório para outro local |
| `rglob()` | Busca arquivos recursivamente por padrão |
| `mime()` | Retorna o MIME type de um arquivo |

```php
use STDW\Support\FileSystem;

FileSystem::unit(1048576);
// '1.00 MB'

FileSystem::size('/path/to/directory');
// 123456 (bytes)

FileSystem::rglob('/path/to/**/*.php');
// ['/path/to/src/Foo.php', '/path/to/src/Bar.php']
```


### Password

Hash, verificação, upgrade, força e validação de senhas.

| Método | Descrição |
|---|---|
| `hash()` | Gera hash com bcrypt ou argon2id |
| `verify()` | Verifica uma senha contra um hash |
| `needsRehash()` | Verifica se um hash precisa ser refeito |
| `upgrade()` | Atualiza um hash quando necessário |
| `algo()` | Detecta o algoritmo usado no hash |
| `strength()` | Retorna força de 0 (muito fraca) a 4 (muito forte) |
| `strengthLabel()` | Retorna um rótulo legível para a pontuação |
| `validate()` | Valida uma senha contra um conjunto de regras |

```php
use STDW\Support\Password;

$hash = Password::hash('secret');
Password::verify('secret', $hash);
// true

Password::strength('MyP@ssw0rd!');
// 4

Password::validate('weak', ['min' => 8]);
// false
```


### Str

Inspeção, transformação e normalização de strings.

| Método | Descrição |
|---|---|
| `empty()` | Verifica se a string está vazia ou só tem espaços |
| `ttrim()` | Apara e colapsa espaços internos em um único espaço |
| `onlyNumbers()` | Remove todos os caracteres que não são dígitos |
| `mask()` | Aplica uma máscara a uma string (seguro para multibyte) |
| `slugify()` | Converte uma string em slug com transliteração |
| `isFqcn()` | Valida se uma string é um FQCN válido |

```php
use STDW\Support\Str;

Str::slugify('São Paulo: A Capital!');
// 'sao-paulo-a-capital'

Str::mask('(##) #####-####', '11999991234');
// '(11) 99999-1234'

Str::onlyNumbers('(11) 99999-1234');
// '11999991234'

Str::isFqcn('App\Models\User');
// true
```


### TTL

Helpers de duração TTL com constantes fixas.

| Método | Descrição |
|---|---|
| `none()` | Retorna 0 (expiração imediata) |
| `seconds()` | Converte segundos em TTL inteiro |
| `minutes()` | Converte minutos em TTL inteiro em segundos |
| `hours()` | Converte horas em TTL inteiro em segundos |
| `days()` | Converte dias em TTL inteiro em segundos |
| `weeks()` | Converte semanas em TTL inteiro em segundos |
| `months()` | Converte meses em TTL inteiro em segundos (30 dias/mês) |
| `years()` | Converte anos em TTL inteiro em segundos (365 dias/ano) |
| `forever()` | Retorna PHP_INT_MAX (não expira) |

```php
use STDW\Support\TTL;

TTL::minutes(30);
// 1800

TTL::days(7);
// 604800

TTL::forever();
// PHP_INT_MAX
```


## 🧠 Por quê?

Aplicações modernas frequentemente precisam de helpers pequenos e confiáveis —
mas frameworks costumam entregar utilitários inchados ou inconsistentes. O
Support resolve isso oferecendo:

- **Comportamento previsível** — cada método faz exatamente o que o nome diz.
- **Tipagem estrita** — compatível com PHPStan nível 9, o nível mais alto de
  análise estática disponível.
- **Zero dependências** — PHP puro, sem pacotes de terceiros. Rápido, portável e
  agnóstico de framework.
- **Cobertura de testes abrangente** — casos de borda, strings multibyte e
  cenários reais.
- **Operações seguras** — tratamento cuidadoso de entradas nulas, multibyte,
  fallbacks de encoding e caminhos de filesystem.

É uma base confiável para sistemas que valorizam clareza, correção e
manutenibilidade de longo prazo.


## 🤝 Contribuições

Contribuições são bem-vindas.
Fique à vontade para abrir issues ou enviar pull requests.

<br>

[<img src="https://cdn.buymeacoffee.com/buttons/v2/default-yellow.png" width="170"/>](https://www.buymeacoffee.com/stougeiro)
