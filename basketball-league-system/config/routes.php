<?php
/**
 * Routes Configuration
 * Definisanje ruta aplikacije
 */

// Home rute
$router->add('', ['controller' => 'Home', 'action' => 'index']);
$router->add('home', ['controller' => 'Home', 'action' => 'index']);
$router->add('about', ['controller' => 'Home', 'action' => 'about']);

// Auth rute
$router->add('login', ['controller' => 'Auth', 'action' => 'login']);
$router->add('logout', ['controller' => 'Auth', 'action' => 'logout']);
$router->add('register', ['controller' => 'Auth', 'action' => 'register']);

// Teams rute
$router->add('teams', ['controller' => 'Teams', 'action' => 'index']);
$router->add('teams/view/{id}', ['controller' => 'Teams', 'action' => 'viewTeam']);
$router->add('teams/create', ['controller' => 'Teams', 'action' => 'create']);
$router->add('teams/edit/{id}', ['controller' => 'Teams', 'action' => 'edit']);
$router->add('teams/delete/{id}', ['controller' => 'Teams', 'action' => 'delete']);
$router->add('teams/search', ['controller' => 'Teams', 'action' => 'search']);
$router->add('teams/export', ['controller' => 'Teams', 'action' => 'export']);

// Players rute
$router->add('players', ['controller' => 'Players', 'action' => 'index']);
$router->add('players/view/{id}', ['controller' => 'Players', 'action' => 'viewPlayer']);
$router->add('players/create', ['controller' => 'Players', 'action' => 'create']);
$router->add('players/edit/{id}', ['controller' => 'Players', 'action' => 'edit']);
$router->add('players/delete/{id}', ['controller' => 'Players', 'action' => 'delete']);
$router->add('players/top-scorers', ['controller' => 'Players', 'action' => 'topScorers']);
$router->add('players/top-assisters', ['controller' => 'Players', 'action' => 'topAssisters']);
$router->add('players/top-rebounders', ['controller' => 'Players', 'action' => 'topRebounders']);
$router->add('players/compare', ['controller' => 'Players', 'action' => 'compare']);
$router->add('players/search', ['controller' => 'Players', 'action' => 'search']);
$router->add('players/export', ['controller' => 'Players', 'action' => 'export']);

// Matches rute
$router->add('matches', ['controller' => 'Matches', 'action' => 'index']);
$router->add('matches/view/{id}', ['controller' => 'Matches', 'action' => 'viewMatch']);
$router->add('matches/create', ['controller' => 'Matches', 'action' => 'create']);
$router->add('matches/edit/{id}', ['controller' => 'Matches', 'action' => 'edit']);
$router->add('matches/delete/{id}', ['controller' => 'Matches', 'action' => 'delete']);
$router->add('matches/live/{id}', ['controller' => 'Matches', 'action' => 'live']);
$router->add('matches/round/{round}', ['controller' => 'Matches', 'action' => 'round']);
$router->add('matches/update-score', ['controller' => 'Matches', 'action' => 'updateScore']);
$router->add('matches/update-player-stats', ['controller' => 'Matches', 'action' => 'updatePlayerStats']);
$router->add('matches/export', ['controller' => 'Matches', 'action' => 'export']);

// Statistics rute
$router->add('statistics', ['controller' => 'Statistics', 'action' => 'index']);
$router->add('statistics/players', ['controller' => 'Statistics', 'action' => 'players']);
$router->add('statistics/teams', ['controller' => 'Statistics', 'action' => 'teams']);
$router->add('statistics/charts', ['controller' => 'Statistics', 'action' => 'charts']);
$router->add('statistics/compare', ['controller' => 'Statistics', 'action' => 'compare']);
$router->add('statistics/season-report', ['controller' => 'Statistics', 'action' => 'seasonReport']);
$router->add('statistics/get-chart-data', ['controller' => 'Statistics', 'action' => 'getChartData']);
$router->add('statistics/export', ['controller' => 'Statistics', 'action' => 'export']);

// Standings (tabela)
$router->add('standings', ['controller' => 'Standings', 'action' => 'index']);

// Admin rute
$router->add('admin', ['controller' => 'Admin', 'action' => 'index']);
$router->add('admin/users', ['controller' => 'Admin', 'action' => 'users']);
$router->add('admin/create-user', ['controller' => 'Admin', 'action' => 'createUser']);
$router->add('admin/edit-user/{id}', ['controller' => 'Admin', 'action' => 'editUser']);
$router->add('admin/delete-user/{id}', ['controller' => 'Admin', 'action' => 'deleteUser']);
$router->add('admin/seasons', ['controller' => 'Admin', 'action' => 'seasons']);
$router->add('admin/create-season', ['controller' => 'Admin', 'action' => 'createSeason']);
$router->add('admin/set-active-season/{id}', ['controller' => 'Admin', 'action' => 'setActiveSeason']);
$router->add('admin/settings', ['controller' => 'Admin', 'action' => 'settings']);
$router->add('admin/backup', ['controller' => 'Admin', 'action' => 'backup']);
$router->add('admin/system-info', ['controller' => 'Admin', 'action' => 'systemInfo']);
?>