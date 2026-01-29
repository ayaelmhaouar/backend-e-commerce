<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Dashboard Simple</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <!-- Style personnalisé -->
    <style>
        :root {
            --primary-color: #3498db;
            --secondary-color: #2c3e50;
            --light-bg: #f8f9fa;
            --border-color: #e9ecef;
        }
        
        body {
            font-family: 'Segoe UI', system-ui, sans-serif;
            background-color: #f5f7fa;
            color: #333;
        }
        
        .sidebar {
            background: white;
            border-right: 1px solid var(--border-color);
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            width: 250px;
            padding: 1rem;
            box-shadow: 2px 0 10px rgba(0,0,0,0.05);
        }
        
        .main-content {
            margin-left: 250px;
            padding: 1.5rem;
        }
        
        .navbar {
            background: white;
            border-bottom: 1px solid var(--border-color);
            padding: 1rem 1.5rem;
        }
        
        .card {
            border: 1px solid var(--border-color);
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.03);
            transition: transform 0.2s;
        }
        
        .card:hover {
            transform: translateY(-2px);
        }
        
        .stat-card {
            padding: 1.5rem;
        }
        
        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
        }
        
        .brand-logo {
            font-weight: 600;
            font-size: 1.5rem;
            color: var(--secondary-color);
            text-decoration: none;
            margin-bottom: 2rem;
            display: block;
        }
        
        .nav-item {
            margin-bottom: 0.5rem;
        }
        
        .nav-link {
            color: #555;
            padding: 0.75rem 1rem;
            border-radius: 8px;
            transition: all 0.3s;
        }
        
        .nav-link:hover, .nav-link.active {
            background-color: rgba(52, 152, 219, 0.1);
            color: var(--primary-color);
        }
        
        .nav-link i {
            width: 20px;
            margin-right: 10px;
        }
        
        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
        }
        
        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
                padding: 1rem 0.5rem;
            }
            
            .sidebar span:not(.brand-logo) {
                display: none;
            }
            
            .main-content {
                margin-left: 70px;
            }
            
            .brand-logo span {
                display: none;
            }
        }
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar d-none d-md-block">
        <a href="#" class="brand-logo d-flex align-items-center">
            <i class="bi bi-speedometer2 me-2"></i>
            <span>Dashboard</span>
        </a>
        
        <nav class="nav flex-column">
            <a href="#" class="nav-link active">
                <i class="bi bi-house-door"></i>
                <span>Accueil</span>
            </a>
           <li class="nav-item">
    <!-- Menu parent avec bouton déroulant -->
    <a href="#adminManagementMenu"
       class="nav-link {{ in_array(Session::get('page'), ['dashboard','edit']) ? 'active' : '' }}"
       data-bs-toggle="collapse"
       aria-expanded="{{ in_array(Session::get('page'), ['dashboard','edit']) ? 'true' : 'false' }}">
        <i class="nav-icon bi bi-speedometer"></i>
        <p>
            Admin Management
            <i class="nav-arrow bi bi-chevron-right float-end"></i>
        </p>
    </a>

    <!-- Sous-menu déroulant -->
    <ul class="nav collapse {{ in_array(Session::get('page'), ['dashboard','update-password']) ? 'show' : '' }}" 
        id="adminManagementMenu">
        <li class="nav-item">
            <a href="{{ url('admin/dashboard') }}" 
               class="nav-link {{ Session::get('page') == 'dashboard' ? 'active' : '' }}">
                <i class="nav-icon bi bi-circle"></i>
                <p>Dashboard</p>
            </a>
        </li>
        <li class="nav-item">
             <a href="{{ route('admin.edit', ['id' => 1]) }}" 
               class="nav-link {{ Session::get('page') == 'edit' ? 'active' : '' }}">
                <i class="nav-icon bi bi-circle"></i>
                <p>Update Password</p>
            </a>
        </li>
        
    </ul>
</li>

            <a href="#" class="nav-link">
                <i class="bi bi-people"></i>
                <span>Utilisateurs</span>
            </a>
            <a href="#" class="nav-link">
                <i class="bi bi-cart"></i>
                <span>Commandes</span>
            </a>
            <a href="#" class="nav-link">
                <i class="bi bi-gear"></i>
                <span>Paramètres</span>
            </a>
            <a href="#" class="nav-link">
                <i class="bi bi-question-circle"></i>
                <span>Aide</span>
            </a>
        </nav>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <!-- Navbar -->
        <nav class="navbar navbar-expand-lg mb-4">
            <div class="container-fluid">
                <button class="btn d-md-none" type="button" data-bs-toggle="collapse" data-bs-target="#sidebarMobile">
                    <i class="bi bi-list"></i>
                </button>
                
                <div class="d-flex align-items-center ms-auto">
                    <div class="me-3">
                        <input type="text" class="form-control form-control-sm" placeholder="Rechercher...">
                    </div>
                    <div class="dropdown">
                        <a href="#" class="d-flex align-items-center text-decoration-none dropdown-toggle" data-bs-toggle="dropdown">
                            
                            <img src="https://ui-avatars.com/api/?name=Admin+User&background=3498db&color=fff" class="user-avatar me-2">
                            <span class="d-none d-md-inline">{{Auth::guard('admin')->user()->nom}}
                                <small>Membre depuis {{Auth::guard('admin')->user()->created_at->format('M. Y')}}</small>
                            </span>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="#"><i class="bi bi-person me-2"></i>Profil</a></li>
                            <li><a class="dropdown-item" href="#"><i class="bi bi-gear me-2"></i>Paramètres</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{url('admin.logout')}}"><i class="bi bi-box-arrow-right me-2"></i>Déconnexion</a></li>
                        </ul>
                    </div>
                </div>
            </div>
        </nav>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card stat-card">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-primary bg-opacity-10 text-primary me-3">
                            <i class="bi bi-currency-dollar"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">€12,580</h5>
                            <p class="text-muted mb-0">Revenus</p>
                            <small class="text-success"><i class="bi bi-arrow-up"></i> 12.5%</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card stat-card">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-success bg-opacity-10 text-success me-3">
                            <i class="bi bi-cart-check"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">1,254</h5>
                            <p class="text-muted mb-0">Commandes</p>
                            <small class="text-success"><i class="bi bi-arrow-up"></i> 8.2%</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card stat-card">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-warning bg-opacity-10 text-warning me-3">
                            <i class="bi bi-people"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">3,215</h5>
                            <p class="text-muted mb-0">Utilisateurs</p>
                            <small class="text-success"><i class="bi bi-arrow-up"></i> 5.7%</small>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 col-sm-6 mb-3">
                <div class="card stat-card">
                    <div class="d-flex align-items-center">
                        <div class="stat-icon bg-info bg-opacity-10 text-info me-3">
                            <i class="bi bi-graph-up"></i>
                        </div>
                        <div>
                            <h5 class="mb-1">85%</h5>
                            <p class="text-muted mb-0">Croissance</p>
                            <small class="text-danger"><i class="bi bi-arrow-down"></i> 2.3%</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts and Tables -->
        <div class="row">
            <!-- Graphique principal -->
            <div class="col-lg-8 mb-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Aperçu des ventes</h5>
                        <!-- <div class="dropdown">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                Ce mois-ci
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#">Cette semaine</a></li>
                                <li><a class="dropdown-item" href="#">Ce mois-ci</a></li>
                                <li><a class="dropdown-item" href="#">Cette année</a></li>
                            </ul>
                        </div> -->
                    </div>
                    <div class="card-body">
                        <!-- Graphique simple (remplacé par un faux graphique pour la démo) -->
                        <div class="position-relative" style="height: 300px;">
                            <div class="d-flex align-items-end" style="height: 100%;">
                                <div class="d-flex flex-column align-items-center mx-2" style="height: 100%; width: 14%;">
                                    <div class="bg-primary bg-opacity-25 rounded-top" style="height: 80%; width: 100%;"></div>
                                    <small class="mt-2">Lun</small>
                                </div>
                                <div class="d-flex flex-column align-items-center mx-2" style="height: 100%; width: 14%;">
                                    <div class="bg-primary bg-opacity-25 rounded-top" style="height: 65%; width: 100%;"></div>
                                    <small class="mt-2">Mar</small>
                                </div>
                                <div class="d-flex flex-column align-items-center mx-2" style="height: 100%; width: 14%;">
                                    <div class="bg-primary bg-opacity-25 rounded-top" style="height: 90%; width: 100%;"></div>
                                    <small class="mt-2">Mer</small>
                                </div>
                                <div class="d-flex flex-column align-items-center mx-2" style="height: 100%; width: 14%;">
                                    <div class="bg-primary bg-opacity-25 rounded-top" style="height: 75%; width: 100%;"></div>
                                    <small class="mt-2">Jeu</small>
                                </div>
                                <div class="d-flex flex-column align-items-center mx-2" style="height: 100%; width: 14%;">
                                    <div class="bg-primary bg-opacity-25 rounded-top" style="height: 95%; width: 100%;"></div>
                                    <small class="mt-2">Ven</small>
                                </div>
                                <div class="d-flex flex-column align-items-center mx-2" style="height: 100%; width: 14%;">
                                    <div class="bg-primary bg-opacity-25 rounded-top" style="height: 60%; width: 100%;"></div>
                                    <small class="mt-2">Sam</small>
                                </div>
                                <div class="d-flex flex-column align-items-center mx-2" style="height: 100%; width: 14%;">
                                    <div class="bg-primary bg-opacity-25 rounded-top" style="height: 85%; width: 100%;"></div>
                                    <small class="mt-2">Dim</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Dernières activités -->
            <div class="col-lg-4 mb-4">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Activités récentes</h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            <div class="list-group-item border-0 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-success bg-opacity-10 p-2 rounded me-3">
                                        <i class="bi bi-cart-check text-success"></i>
                                    </div>
                                    <div>
                                        <p class="mb-1">Nouvelle commande #1254</p>
                                        <small class="text-muted">Il y a 5 minutes</small>
                                    </div>
                                </div>
                            </div>
                            <div class="list-group-item border-0 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 p-2 rounded me-3">
                                        <i class="bi bi-person-plus text-primary"></i>
                                    </div>
                                    <div>
                                        <p class="mb-1">Nouvel utilisateur inscrit</p>
                                        <small class="text-muted">Il y a 1 heure</small>
                                    </div>
                                </div>
                            </div>
                            <div class="list-group-item border-0 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-warning bg-opacity-10 p-2 rounded me-3">
                                        <i class="bi bi-graph-up-arrow text-warning"></i>
                                    </div>
                                    <div>
                                        <p class="mb-1">Objectif de vente atteint</p>
                                        <small class="text-muted">Il y a 2 heures</small>
                                    </div>
                                </div>
                            </div>
                            <div class="list-group-item border-0 py-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-info bg-opacity-10 p-2 rounded me-3">
                                        <i class="bi bi-chat-dots text-info"></i>
                                    </div>
                                    <div>
                                        <p class="mb-1">Nouveau commentaire</p>
                                        <small class="text-muted">Il y a 3 heures</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Dernières commandes -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">Dernières commandes</h5>
                        <a href="#" class="btn btn-sm btn-outline-primary">Voir tout</a>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead>
                                    <tr>
                                        <th>ID Commande</th>
                                        <th>Client</th>
                                        <th>Date</th>
                                        <th>Montant</th>
                                        <th>Statut</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <tr>
                                        <td>#1254</td>
                                        <td>Jean Dupont</td>
                                        <td>15/03/2024</td>
                                        <td>€245.99</td>
                                        <td><span class="badge bg-success">Livré</span></td>
                                    </tr>
                                    <tr>
                                        <td>#1253</td>
                                        <td>Marie Martin</td>
                                        <td>14/03/2024</td>
                                        <td>€189.50</td>
                                        <td><span class="badge bg-warning">En cours</span></td>
                                    </tr>
                                    <tr>
                                        <td>#1252</td>
                                        <td>Pierre Lambert</td>
                                        <td>14/03/2024</td>
                                        <td>€320.00</td>
                                        <td><span class="badge bg-success">Livré</span></td>
                                    </tr>
                                    <tr>
                                        <td>#1251</td>
                                        <td>Sophie Bernard</td>
                                        <td>13/03/2024</td>
                                        <td>€95.75</td>
                                        <td><span class="badge bg-danger">Annulé</span></td>
                                    </tr>
                                    <tr>
                                        <td>#1250</td>
                                        <td>Thomas Petit</td>
                                        <td>12/03/2024</td>
                                        <td>€450.25</td>
                                        <td><span class="badge bg-info">Expédié</span></td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Script simple pour le menu mobile
        document.addEventListener('DOMContentLoaded', function() {
            // Gestion du responsive
            function handleResize() {
                if (window.innerWidth < 768) {
                    document.querySelector('.sidebar').classList.add('d-none');
                } else {
                    document.querySelector('.sidebar').classList.remove('d-none');
                }
            }
            
            window.addEventListener('resize', handleResize);
            handleResize();
        });
    </script>
</body>
</html>