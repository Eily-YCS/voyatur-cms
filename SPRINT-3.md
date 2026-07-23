# Sprint 3 — Integração do site público ao CMS

## Entregue nesta sprint

- O site oficial atual foi incorporado ao projeto.
- `index.html` virou `index.php`.
- A raiz do projeto agora exibe o site público.
- O painel continua disponível em `/admin`.
- As configurações do banco controlam:
  - nome da empresa;
  - título e subtítulo do banner;
  - texto e link do botão principal;
  - WhatsApp;
  - Instagram;
  - e-mail;
  - telefone;
  - endereço;
  - link do Viaje com Elas.
- Blog e artigos foram preservados como páginas estáticas nesta etapa.

## Teste local

1. Copie os arquivos para `C:\xampp\htdocs\voyatur-cms`.
2. Ligue Apache e MySQL no XAMPP.
3. Abra `http://localhost/voyatur-cms/`.
4. Abra `http://localhost/voyatur-cms/admin/settings.php`.
5. Altere o título do banner, salve e atualize a página inicial.

## Commit sugerido

```bash
git add .
git commit -m "feat: integra site público ao CMS"
git push origin develop
```
