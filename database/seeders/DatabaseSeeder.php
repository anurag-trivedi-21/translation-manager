<?php

namespace Database\Seeders;

use App\Models\Locale;
use App\Models\Tag;
use App\Models\Translation;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Disable foreign key checks
        Schema::disableForeignKeyConstraints();
        
        // Create test user
        User::firstOrCreate(
            ['email' => 'test@example.com'],
            [
                'name' => 'Test User',
                'password' => Hash::make('password'),
            ]
        );

        // Create locales
        $locales = [
            ['code' => 'en', 'name' => 'English', 'is_active' => true],
            ['code' => 'fr', 'name' => 'French', 'is_active' => true],
            ['code' => 'es', 'name' => 'Spanish', 'is_active' => true],
            ['code' => 'de', 'name' => 'German', 'is_active' => true],
            ['code' => 'it', 'name' => 'Italian', 'is_active' => true],
        ];

        foreach ($locales as $locale) {
            Locale::firstOrCreate(['code' => $locale['code']], $locale);
        }

        // Create tags
        $tags = [
            ['name' => 'mobile', 'description' => 'Mobile application translations'],
            ['name' => 'desktop', 'description' => 'Desktop application translations'],
            ['name' => 'web', 'description' => 'Web application translations'],
            ['name' => 'admin', 'description' => 'Admin panel translations'],
            ['name' => 'api', 'description' => 'API response translations'],
        ];

        foreach ($tags as $tag) {
            Tag::firstOrCreate(['name' => $tag['name']], $tag);
        }

        // Create translations
        $translations = [
            ['key' => 'auth.login', 'en' => 'Login', 'fr' => 'Connexion', 'es' => 'Iniciar sesión', 'de' => 'Anmelden', 'it' => 'Accedi'],
            ['key' => 'auth.logout', 'en' => 'Logout', 'fr' => 'Déconnexion', 'es' => 'Cerrar sesión', 'de' => 'Abmelden', 'it' => 'Esci'],
            ['key' => 'auth.register', 'en' => 'Register', 'fr' => 'Registrer', 'es' => 'Registrarse', 'de' => 'Registrieren', 'it' => 'Registrati'],
            ['key' => 'dashboard.welcome', 'en' => 'Welcome to Dashboard', 'fr' => 'Bienvenue au tableau de bord', 'es' => 'Bienvenido al panel', 'de' => 'Willkommen im Dashboard', 'it' => 'Benvenuto nella dashboard'],
            ['key' => 'dashboard.title', 'en' => 'Dashboard', 'fr' => 'Tableau de bord', 'es' => 'Panel', 'de' => 'Dashboard', 'it' => 'Dashboard'],
            ['key' => 'common.save', 'en' => 'Save', 'fr' => 'Enregistrer', 'es' => 'Guardar', 'de' => 'Speichern', 'it' => 'Salva'],
            ['key' => 'common.cancel', 'en' => 'Cancel', 'fr' => 'Annuler', 'es' => 'Cancelar', 'de' => 'Abbrechen', 'it' => 'Annulla'],
            ['key' => 'common.delete', 'en' => 'Delete', 'fr' => 'Supprimer', 'es' => 'Eliminar', 'de' => 'Löschen', 'it' => 'Elimina'],
            ['key' => 'common.edit', 'en' => 'Edit', 'fr' => 'Modifier', 'es' => 'Editar', 'de' => 'Bearbeiten', 'it' => 'Modifica'],
            ['key' => 'common.add', 'en' => 'Add', 'fr' => 'Ajouter', 'es' => 'Agregar', 'de' => 'Hinzufügen', 'it' => 'Aggiungi'],
            ['key' => 'errors.not_found', 'en' => 'Not Found', 'fr' => 'Non trouvé', 'es' => 'No encontrado', 'de' => 'Nicht gefunden', 'it' => 'Non trovato'],
            ['key' => 'errors.unauthorized', 'en' => 'Unauthorized', 'fr' => 'Non autorisé', 'es' => 'No autorizado', 'de' => 'Nicht autorisiert', 'it' => 'Non autorizzato'],
            ['key' => 'errors.server_error', 'en' => 'Server Error', 'fr' => 'Erreur serveur', 'es' => 'Error del servidor', 'de' => 'Serverfehler', 'it' => 'Errore del server'],
            ['key' => 'success.created', 'en' => 'Successfully created', 'fr' => 'Créé avec succès', 'es' => 'Creado exitosamente', 'de' => 'Erfolgreich erstellt', 'it' => 'Creato con successo'],
            ['key' => 'success.updated', 'en' => 'Successfully updated', 'fr' => 'Mis à jour avec succès', 'es' => 'Actualizado exitosamente', 'de' => 'Erfolgreich aktualisiert', 'it' => 'Aggiornato con successo'],
        ];

        $locales = Locale::all()->keyBy('code');
        $tags = Tag::all()->keyBy('name');

        foreach ($translations as $translation) {
            $key = $translation['key'];
            foreach (['en', 'fr', 'es', 'de', 'it'] as $code) {
                $trans = Translation::firstOrCreate(
                    ['key' => $key, 'locale_id' => $locales[$code]->id],
                    ['value' => $translation[$code]]
                );
                // Attach some random tags
                $randomTags = $tags->random(rand(1, 2))->pluck('id');
                $trans->tags()->attach($randomTags);
            }
        }

        // Re-enable foreign key checks
        Schema::enableForeignKeyConstraints();

        echo "Basic data seeded. Run 'php artisan db:seed --class=LargeDataSeeder' for 100k+ records.\n";
    }
}
