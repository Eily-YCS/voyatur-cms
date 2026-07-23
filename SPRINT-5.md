# Sprint 5 — Conteúdo institucional, menu e serviços

## Entregas

- Editor do conteúdo das seções Sobre, Destinos, Serviços, Como funciona, Social, CTA e Rodapé.
- Gerenciamento completo dos serviços: cadastrar, editar, ocultar, ordenar e excluir.
- Gerenciamento do menu do cabeçalho e do rodapé.
- Página inicial integrada às novas configurações e tabelas.
- Dashboard com contadores de destinos, serviços e itens do menu.

## Banco de dados

Importe `database/sprint5_site_content.sql` no banco `voyatur_cms`.

O script pode ser executado com segurança em uma instalação que já tenha as Sprints 1 a 4.

## Testes

1. Acesse `/admin/site-content.php`, altere um texto e confirme na página inicial.
2. Acesse `/admin/services.php`, crie um serviço publicado e confirme na seção Serviços.
3. Acesse `/admin/menu-items.php`, altere a ordem ou o nome de um item e confirme no cabeçalho e rodapé.
4. Oculte um serviço e um item do menu e verifique que eles deixam de aparecer sem serem excluídos.

## Commit sugerido

`feat(site): adiciona conteúdo institucional, menu e serviços`
