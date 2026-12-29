# Calendário — Colégio Santa Maria

Precisa de hospedagem com PHP 8.1+ e MySQL (ex.: HostGator). Não funciona como site estático.

1. Crie o banco e o usuário no cPanel e importe `sql/schema.sql`.
2. Envie os arquivos para `public_html/calendario`.
3. Preencha `config.php` e defina `SETUP_KEY` com um texto longo.
4. Acesse `/calendario/tools/criar-usuario.php` e crie um usuário para cada pessoa.
5. Volte `SETUP_KEY` para `''` e apague `tools/`.
6. Ative o SSL (https).

## Logo
Salve como `assets/logo.png` (ou .svg, .jpg, .webp). O nome precisa ser `logo`.

## Trazer os eventos antigos
No calendário antigo, "Baixar backup". No novo, "Restaurar backup".
