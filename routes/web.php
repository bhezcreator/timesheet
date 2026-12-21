<?php

use App\Livewire\Activities\CreateUpdate as ActivitiesCreateUpdate;
use App\Livewire\Activities\Index as ActivitiesIndex;
use App\Livewire\Activities\UserActivities;
use App\Livewire\Activities\TimesheetCalendar as ActivitiesTimesheetCalendar;
use App\Livewire\Settings\ActivityLogs;
use App\Livewire\NotificationsIndex;
use App\Livewire\Permissions\Index as PermissionIndex;
use App\Livewire\Projects\AttributesProject;
use App\Livewire\Projects\Index as ProjectsIndex;
use App\Livewire\Projects\Show as ProjectsShow;
use App\Livewire\Projects\SubProjectManager;
use App\Livewire\Rapports\CreateUpdate as RapportsCreateUpdate;
use App\Livewire\Rapports\PrintReport;
use App\Livewire\Rapports\RapportIndex as RapportsIndex;
use App\Livewire\Reports\PrintReports;
use App\Livewire\Reports\ReportList;
use App\Livewire\Roles\Index as RolesIndex;
use App\Livewire\Users\Index as UsersIndex;
use App\Livewire\Users\SettingsTabs;
use App\Livewire\Users\Show as UsersShow;
use App\Livewire\Validates\SupervisedReports;
use App\Livewire\Validates\ValidationShow;
use App\Livewire\Presente\Index as PresenteIndex;
use App\Livewire\Presence\Scanner;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Livewire\Attendance\MarkAttendance;
use App\Livewire\Documentation\Index;

// Dans routes/web.php
use Illuminate\Support\Facades\Route;

Route::view('/', 'welcome');

Route::get('/documentation', Index::class)
    ->name('documentation.index');

Route::view('dashboard', 'dashboard')
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

Route::view('profile', 'profile')
    ->middleware(['auth'])
    ->name('profile');

Route::middleware(['auth'])
    ->prefix('admin')
    ->group(function () {

        // Présences
    Route::get('/presente', PresenteIndex::class)
        ->name('presente.index')
        ->middleware('can:presente.voir');

            Route::get('/presence/scanner/{office?}', Scanner::class)
        ->name('presente.scanner');

        Route::get('/logs', ActivityLogs::class)->name('logs.index');

        Route::get('/notifications', NotificationsIndex::class)
            ->name('notifications.index');

        Route::get('/permissions', PermissionIndex::class)
            ->name('permissions.index');

        Route::get('/roles', RolesIndex::class)
            ->name('roles.index');

        // Route pour la liste principale des projets (votre exemple)
        Route::get('/projects', ProjectsIndex::class)
            ->name('projects.index');

        Route::get('/projects/{projectId}/show', ProjectsShow::class)
            ->name('projects.show');

        // Route pour la gestion des sous-projets liés à un projet spécifique
        Route::get('/projects/{projectId}/sub-projects', SubProjectManager::class)
            ->name('projects.subprojects');

        Route::get('/activities/index', ActivitiesIndex::class)->name('activities.index');

        // Le point d'interrogation "?" rend l'ID de l'activité optionnel (Création si vide, Modification si présent)
        Route::get('/activities/form', ActivitiesCreateUpdate::class)
            ->name('activities.create');

        Route::get('/activities/{activityId?}/form', ActivitiesCreateUpdate::class)
            ->name('activities.update');

        // Superviseur : voir les activités du supervisé et modifier le statut
        Route::get('/activities/supervise/{userId}', UserActivities::class)
          ->name('activities.supervise');
        
            
        // Superviseur : marquer la présence d'un agent (pointage) pour un bureau spécifique
        Route::get('/users/{userId}/attendance/mark', MarkAttendance::class)
            ->name('attendance.mark');

        Route::get('/activities/Timesheet/Calendar', ActivitiesTimesheetCalendar::class)->name('timesheet.calendar');

        Route::get('/rapports/index', RapportsIndex::class)
            ->name('rapports.index');
        // Route pour la création (sans paramètre)
        Route::get('/rapports/form', RapportsCreateUpdate::class)
            ->name('rapports.create');

        Route::get('/rapports/{reportId?}/form', RapportsCreateUpdate::class)
            ->name('rapports.update');

        // Route sécurisée qui demande l'identifiant du rapport à imprimer
        Route::get('/rapports/{reportId}/print', PrintReport::class)
            ->name('rapports.print');

        // Liste rapports pour Admin
        Route::get('/reports', ReportList::class)->name('reports.index');

        // Impression de la liste de rapport
        Route::get('/rapports/{filters}/listprint', PrintReports::class)
            ->name('reports.print');

        Route::get('/validates/supervisor', SupervisedReports::class)
            ->name('validations.supervisor');

        Route::get('/validations/{report}/show', ValidationShow::class)
            ->name('validations.show');

        Route::get('/users', UsersIndex::class)
            ->name('users.index');

        Route::get('/users/{userId}/show', UsersShow::class)
            ->name('users.show');

        Route::get('/users/{userId}/attributes-projects', AttributesProject::class)
            ->name('users.attributes_projects');

        Route::get('/settings', SettingsTabs::class)
            ->name('settings');
    });

require __DIR__.'/auth.php';
