<?php
require __DIR__ .'/../config/database.php';

$stmt=$pdo->query('SELECT * FROM utilisateurs ');
$utilisateurs=$stmt->fetchAll();

?>




<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Utilisateurs — CRUD</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-950 text-slate-100 min-h-screen antialiased">
  <div class="max-w-6xl mx-auto px-4 py-8 space-y-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
      <div>
        <h1 class="text-2xl font-semibold tracking-tight text-white">Utilisateurs</h1>
        <p class="text-sm text-slate-400">Gestion des comptes (Create, Read, Update, Delete)</p>
      </div>
      <div class="flex items-center gap-3">
        <div class="relative">
          <input
            type="text"
            placeholder="Rechercher nom, email..."
            class="w-64 rounded-lg bg-slate-900 border border-slate-800 px-3.5 py-2 text-sm text-slate-100 placeholder-slate-500 focus:outline-none focus:border-indigo-500"
          />
        </div>
        <button
          type="button"
          class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 hover:bg-indigo-500 px-4 py-2 text-sm font-medium text-white transition"
        >
          <span>+</span>
          <span>Ajouter</span>
        </button>
      </div>
    </div>

    <!-- Stats -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
      <div class="rounded-xl bg-slate-900/80 border border-slate-800 p-4">
        <p class="text-xs uppercase tracking-wider text-slate-400">Total</p>
        <p class="mt-1 text-2xl font-semibold text-white">3</p>
      </div>
      <div class="rounded-xl bg-slate-900/80 border border-slate-800 p-4">
        <p class="text-xs uppercase tracking-wider text-slate-400">Actifs</p>
        <p class="mt-1 text-2xl font-semibold text-emerald-400">3</p>
      </div>
      <div class="rounded-xl bg-slate-900/80 border border-slate-800 p-4">
        <p class="text-xs uppercase tracking-wider text-slate-400">Admins</p>
        <p class="mt-1 text-2xl font-semibold text-indigo-400">1</p>
      </div>
    </div>

    <!-- Table Card -->
    <div class="rounded-xl bg-slate-900/80 border border-slate-800 overflow-hidden">
    <div class="overflow-x-auto">
    <table class="w-full text-left text-sm">
          <thead class="bg-slate-900 border-b border-slate-800 text-xs uppercase tracking-wider text-slate-400">
            <tr>
              <th class="px-5 py-3.5">Utilisateur</th>
              <th class="px-5 py-3.5">Email</th>
              <th class="px-5 py-3.5">Rôle</th>
              <th class="px-5 py-3.5">Statut</th>
              <th class="px-5 py-3.5 text-right">Actions</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-slate-800/80">
            <?php if(!empty($utilisateurs))
              $message="ni utilisateurs disponible";
              echo $message ;
              exit;
              ?>
            <tr class="hover:bg-slate-800/40 transition">
              <td class="px-5 py-4">
                <div class="flex items-center gap-3">
                  <div class="h-9 w-9 rounded-full bg-indigo-500/20 text-indigo-300 flex items-center justify-center font-medium">
                    A
                  </div>
                  <div>
                    <p class="font-medium text-white">Admin Astro</p>
                    <p class="text-xs text-slate-500">#1</p>
                  </div>
                </div>
              </td>
              <td class="px-5 py-4 text-slate-300">admin@astronight.ma</td>
              <td class="px-5 py-4">
                <span class="inline-flex items-center rounded-full bg-indigo-500/15 px-2.5 py-0.5 text-xs font-medium text-indigo-300 ring-1 ring-inset ring-indigo-500/30">
                  admin
                </span>
              </td>
              <td class="px-5 py-4">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/15 px-2.5 py-0.5 text-xs font-medium text-emerald-300">
                  <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                  Actif
                </span>
              </td>
              <td class="px-5 py-4 text-right">
                <div class="inline-flex items-center gap-2">
                  <button class="rounded-md border border-slate-700 hover:border-slate-500 hover:bg-slate-800 px-2.5 py-1 text-xs font-medium text-slate-200 transition">
                    Modifier
                  </button>
                  <button class="rounded-md border border-rose-500/30 hover:bg-rose-500/15 px-2.5 py-1 text-xs font-medium text-rose-300 transition">
                    Supprimer
                  </button>
                </div>
              </td>
            </tr>

            <tr class="hover:bg-slate-800/40 transition">
              <td class="px-5 py-4">
                <div class="flex items-center gap-3">
                  <div class="h-9 w-9 rounded-full bg-slate-700/60 text-slate-200 flex items-center justify-center font-medium">
                    Y
                  </div>
                  <div>
                    <p class="font-medium text-white">Youssef El Mansouri</p>
                    <p class="text-xs text-slate-500">#2</p>
                  </div>
                </div>
              </td>
              <td class="px-5 py-4 text-slate-300">youssef@example.com</td>
              <td class="px-5 py-4">
                <span class="inline-flex items-center rounded-full bg-slate-700/60 px-2.5 py-0.5 text-xs font-medium text-slate-300 ring-1 ring-inset ring-slate-600/40">
                  visiteur
                </span>
              </td>
              <td class="px-5 py-4">
                <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-500/15 px-2.5 py-0.5 text-xs font-medium text-emerald-300">
                  <span class="h-1.5 w-1.5 rounded-full bg-emerald-400"></span>
                  Actif
                </span>
              </td>
              <td class="px-5 py-4 text-right">
                <div class="inline-flex items-center gap-2">
                  <button class="rounded-md border border-slate-700 hover:border-slate-500 hover:bg-slate-800 px-2.5 py-1 text-xs font-medium text-slate-200 transition">
                    Modifier
                  </button>
                  <button class="rounded-md border border-rose-500/30 hover:bg-rose-500/15 px-2.5 py-1 text-xs font-medium text-rose-300 transition">
                    Supprimer
                  </button>
                </div>
              </td>
            </tr>
          </tbody>
        </table>
      </div>
    </div>

    <!-- Modal Create / Edit (UI statique) -->
    <div class="rounded-xl bg-slate-900 border border-slate-800 p-6 max-w-xl">
      <div class="flex items-center justify-between mb-4">
        <h2 class="text-lg font-medium text-white">Ajouter / Modifier un utilisateur</h2>
        <button class="text-slate-400 hover:text-white text-sm">✕</button>
      </div>
      <form class="space-y-4">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-medium text-slate-300 mb-1.5">Nom</label>
            <input type="text" placeholder="Nom complet" class="w-full rounded-lg bg-slate-950 border border-slate-800 px-3 py-2 text-sm text-white focus:outline-none focus:border-indigo-500" />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-300 mb-1.5">Email</label>
            <input type="email" placeholder="email@exemple.com" class="w-full rounded-lg bg-slate-950 border border-slate-800 px-3 py-2 text-sm text-white focus:outline-none focus:border-indigo-500" />
          </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
          <div>
            <label class="block text-xs font-medium text-slate-300 mb-1.5">Mot de passe</label>
            <input type="password" placeholder="••••••••" class="w-full rounded-lg bg-slate-950 border border-slate-800 px-3 py-2 text-sm text-white focus:outline-none focus:border-indigo-500" />
          </div>
          <div>
            <label class="block text-xs font-medium text-slate-300 mb-1.5">Rôle</label>
            <select class="w-full rounded-lg bg-slate-950 border border-slate-800 px-3 py-2 text-sm text-white focus:outline-none focus:border-indigo-500">
              <option value="visiteur">visiteur</option>
              <option value="admin">admin</option>
            </select>
          </div>
        </div>
        <label class="inline-flex items-center gap-2 text-sm text-slate-300 cursor-pointer">
          <input type="checkbox" checked class="rounded border-slate-700 bg-slate-950 text-indigo-600 focus:ring-indigo-500" />
          Compte actif
        </label>
        <div class="flex justify-end gap-2 pt-2">
          <button type="button" class="rounded-lg border border-slate-700 px-4 py-2 text-sm text-slate-300 hover:bg-slate-800">
            Annuler
          </button>
          <button type="submit" class="rounded-lg bg-indigo-600 hover:bg-indigo-500 px-4 py-2 text-sm font-medium text-white">
            Enregistrer
          </button>
        </div>
      </form>
    </div>

  </div>
</body>
</html>