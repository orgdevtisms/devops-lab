# Câmeras PMMC (MediaMTX → PHP)

Página PHP que exibe as câmeras `camera1` e `camera2` do MediaMTX (WebRTC com reserva automática em HLS).

## Estrutura
```
index.php  whep.php  hls.php  config.php  assets/
Dockerfile  docker-compose.yml  .env.example
```

## Rodar com Docker Compose
```bash
git clone https://github.com/SEU_USUARIO/SEU_REPO.git
cd SEU_REPO
cp .env.example .env && nano .env      # IP do MediaMTX e senha
docker compose up -d --build
```
Acesse: `http://IP_DO_SERVIDOR:8080`

## Direto do GitHub (sem clonar)
Build da imagem direto da URL do repositório (sem clonar):
```bash
docker build -t cameras-pmmc https://github.com/SEU_USUARIO/SEU_REPO.git#main
docker run -d --name cameras-pmmc --restart unless-stopped -p 8080:80 \
  -e MEDIAMTX_HOST=192.168.0.10 -e MEDIAMTX_USER=user01 -e MEDIAMTX_PASS='senha' \
  cameras-pmmc
```

## Portainer (Stack a partir de repositório Git)
1. Stacks → Add stack → **Repository**
2. Repository URL: a do GitHub • Reference: `refs/heads/main` • Compose path: `docker-compose.yml`
3. Repositório privado: ative *Authentication* e use um Personal Access Token (somente leitura)
4. Em *Environment variables*, cadastre `MEDIAMTX_HOST`, `MEDIAMTX_PASS` etc. (veja `.env.example`)
5. (Opcional) *GitOps updates* / webhook para redeploy a cada push

## Rede / portas
- Container → MediaMTX: TCP 8889 (WebRTC) e 8888 (HLS)
- Navegador → MediaMTX: **UDP 8189** (mídia WebRTC). Se bloqueada, a página cai sozinha em HLS.

## Em um Apache existente (vários sites)
Copie/clone a pasta para o diretório dos sites (ex.: `.../htdocs/cameras`) e acesse `http://IP:8080/cameras/`.
Crie `config.local.php` (fora do Git) com `mediamtx_host`, `user` e `pass`. Requer PHP 7.4+ com a extensão **curl**.
