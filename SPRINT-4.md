# Sprint 4 — Destinos

## Entregas

- CRUD completo de destinos no painel.
- Upload seguro de imagens JPG, PNG e WEBP (até 5 MB).
- Publicação, destaque e ordem de exibição.
- Carrossel da página inicial alimentado pelo banco.
- Contagem de destinos no dashboard.
- Dados atuais do site incluídos como carga inicial.

## Instalação

1. Copie o conteúdo desta pasta sobre `C:\xampp\htdocs\voyatur-cms`.
2. No phpMyAdmin, selecione o banco `voyatur_cms`.
3. Importe `database/sprint4_destinations.sql`.
4. Acesse `http://localhost/voyatur-cms/admin/destinations.php`.

## Teste rápido

- Cadastre um destino com imagem.
- Marque **Publicado** e **Destacar na página inicial**.
- Atualize `http://localhost/voyatur-cms/`.
- Edite a ordem, oculte e exclua para validar o CRUD.

## Commit sugerido

```bash
git add .
git commit -m "feat: adiciona gerenciamento de destinos"
git push origin develop
```
