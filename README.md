# Presspack

> Rendi fantastico lo sviluppo di temi WordPress con un workflow moderno basato su Vite.

## 🚀 Requisiti

- Node.js 16+
- NPM o Yarn
- PHP 7.4+ e Composer
- Docker Desktop (Mac / Windows / Linux)
- Docker Compose

## 🛠️ Inizio Rapido

### 1. Installazione Dipendenze
Apri il terminale nella root del progetto ed esegui:

```bash
# Installazione dipendenze Frontend
npm install

# Installazione dipendenze Backend (Plugin/Composer)
composer install
```

### 2. Avvio Ambiente Docker
Avvia i container di WordPress e Database:

```bash
docker-compose up -d
```

### 3. Avvio Server di Sviluppo
Per abilitare l'Hot Module Replacement (HMR) e compilare gli asset in tempo reale:

```bash
npm run start
```
Il server Vite sarà disponibile su `http://localhost:5173`. Grazie al proxy configurato, le richieste a WordPress verranno inoltrate automaticamente al container Docker.

## 💻 Sviluppo Locale

- **Frontend**: Lavora all'interno della cartella `src/`. Vite gestisce automaticamente la compilazione di SCSS e JS.
- **Backend**: I file del tema si trovano in `theme/`.
- **HMR**: Qualsiasi modifica ai file in `src/` verrà applicata istantaneamente nel browser senza necessità di ricaricare la pagina.

## 📦 Gestione della Build e Produzione

### Creazione della Build
Quando sei pronto per portare il sito online, devi generare i file ottimizzati:

```bash
npm run build
```

**Cosa succede durante la build?**
1. Vite compila e minifca tutto il JS e il CSS.
2. I file vengono depositati in `theme/public/` con un **hash nel nome** (es. `main.a1b2c3d4.js`) per evitare problemi di cache dei browser.
3. Viene generato il file `theme/public/assets.json` che mappa i nomi originali ai nomi compilati.

### Caricamento su Server (Deploy)

Per pubblicare il tema su un server di produzione, segui questi passaggi:

1. **Carica i file**: Copia l'intera cartella `theme/` sul server (via FTP, SSH o Git). Assicurati che la cartella `theme/public/` (generata dalla build) sia inclusa.
2. **Configurazione**: Il tema rileverà automaticamente che non sei in locale e leggerà i file da `assets.json` invece che dal server Vite.
3. **Verifica**: Assicurati che i permessi della cartella `theme/public/` permettano la lettura dei file al server web.

> **⚠️ Attenzione**: Non caricare mai la cartella `src/`, `node_modules/` o i file di configurazione di Vite sul server di produzione. Carica solo la cartella `theme/`.

## 📁 Struttura del Progetto

- `src/`: Codice sorgente (non va in produzione).
  - `js/`: Logica JS divisa per rotte (`routes/`) e utility (`util/`).
  - `scss/`: Stili organizzati in parziali, compilati in `application.scss` e `editor.scss`.
  - `images/`: Asset grafici sorgenti.
- `theme/`: Il tema WordPress effettivo (va in produzione).
  - `public/`: Asset compilati da Vite e `assets.json`.
  - `inc/` & `init/`: Logica backend, ACF, CPT e hook.
  - `template-parts/`: Componenti PHP riutilizzabili.
- `plugin/`: Plugin dedicati al progetto.

## ⚙️ Consigli Utili

### Alias di Percorso
Usa l'alias `@` per importare file da `src/` senza usare percorsi relativi complessi:
`import { helper } from '@/js/util/helpers';`

### Gestione Porte
Se cambi la porta di WordPress in `docker-compose.yml`, aggiorna l'indirizzo del `target` nella sezione `proxy` di `vite.config.js` per mantenere attivo l'HMR.

### Backup e Ripristino Database (Docker)

**Export Database:**
```bash
docker exec -it host_db_1 /usr/bin/mysqldump -u username -ppassword database_name > backup.sql
```

**Import Database:**
```bash
docker exec -i host_db_1 /usr/bin/mysql -u username -ppassword database_name < backup.sql
```

## 👥 Autori

- Jared Palmer [@jaredpalmer](https://twitter.com/jaredpalmer)
- Enrico Cicconi @Piramid
- Elia Pellgrino @Piramid
- Alessio Cracchiolo @ArmandoTesta
