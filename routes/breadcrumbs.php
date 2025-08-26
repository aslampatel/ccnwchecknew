<?php

// Dashboard
Breadcrumbs::register('dashboard', function($breadcrumbs) {
    $breadcrumbs->push('Dashboard', route('home'));
});

/*
|--------------------------------------------------------------------------
| Everything under the Clients Section
|--------------------------------------------------------------------------
*/

// Dashboard > Clients
Breadcrumbs::register('admin.clients.index', function($breadcrumbs)
{
    $breadcrumbs->parent('dashboard');
    $breadcrumbs->push('Clients', route('admin.clients.index'));
});

// Dashboard > Clients > Create
Breadcrumbs::register('admin.clients.create', function($breadcrumbs)
{
    $breadcrumbs->parent('admin.clients.index');
    $breadcrumbs->push('Create', route('admin.clients.create'));
});

// Dashboard > Clients > [Client]
Breadcrumbs::register('admin.clients.show', function($breadcrumbs, $client)
{
    $breadcrumbs->parent('admin.clients.index');
    $breadcrumbs->push($client->name, route('admin.clients.show', $client));
});

// Dashboard > Clients > [Client] > Edit
Breadcrumbs::register('admin.clients.edit', function($breadcrumbs, $client)
{
    $breadcrumbs->parent('admin.clients.show', $client);
    $breadcrumbs->push('Edit', route('admin.clients.edit', $client));
});

// Dashboard > Clients > [Client] > Files
Breadcrumbs::register('admin.clients.files', function($breadcrumbs, $client)
{
    $breadcrumbs->parent('admin.clients.show', $client);
    $breadcrumbs->push('Files', route('admin.clients.files', $client));
});

// Dashboard > Clients > [Client] > Entities > Create
Breadcrumbs::register('admin.clients.entities.create', function($breadcrumbs, $client)
{
    $breadcrumbs->parent('admin.clients.show', $client);
    $breadcrumbs->push('Entities', '');
    $breadcrumbs->push('Create', route('admin.clients.entities.create', $client));
});

// Dashboard > Clients > [Client] > Entities > [Entity]
Breadcrumbs::register('admin.clients.entities.show', function($breadcrumbs, $client, $entity)
{
    $breadcrumbs->parent('admin.clients.show', $client);
    $breadcrumbs->push('Entities', '');
    $breadcrumbs->push($entity->name, route('admin.clients.entities.show', [
        'client' => $client,
        'entity' => $entity
    ]));
});

// Dashboard > Clients > [Client] > Entities > [Entity] > Files
Breadcrumbs::register('admin.clients.entities.files', function($breadcrumbs, $client, $entity)
{
    $breadcrumbs->parent('admin.clients.entities.show', $client, $entity);
    $breadcrumbs->push('Files', route('admin.clients.entities.files', [
        'client' => $client,
        'entity' => $entity
    ]));
});

// Dashboard > Clients > [Client] > Entities > [Entity] > Edit
Breadcrumbs::register('admin.clients.entities.edit', function($breadcrumbs, $client, $entity)
{
    $breadcrumbs->parent('admin.clients.entities.show', $client, $entity);
    $breadcrumbs->push('Edit', route('admin.clients.entities.edit', [
        'client' => $client,
        'entity' => $entity
    ]));
});

// Dashboard > Clients > [Client] > Entities > [Entity] > Jobs > Create
Breadcrumbs::register('admin.clients.entities.jobs.create', function($breadcrumbs, $client, $entity)
{
    $breadcrumbs->parent('admin.clients.entities.show', $client, $entity);
    $breadcrumbs->push('Jobs', '');
    $breadcrumbs->push('Create', route('admin.clients.entities.edit', [
        'client' => $client,
        'entity' => $entity
    ]));
});


// Dashboard > Clients > [Client] > Entities > [Entity] > Jobs > [Job]
Breadcrumbs::register('admin.clients.entities.jobs.show', function($breadcrumbs, $client, $entity, $job)
{
    $breadcrumbs->parent('admin.clients.entities.show', $client, $entity);
    $breadcrumbs->push('Jobs', '');
    $breadcrumbs->push($job->name, route('admin.clients.entities.jobs.show', [
        'client' => $client,
        'entity' => $entity,
        'job' => $job
    ]));
});

// Dashboard > Clients > [Client] > Entities > [Entity] > Jobs > [Job] > Files
Breadcrumbs::register('admin.clients.entities.jobs.files', function($breadcrumbs, $client, $entity, $job)
{
    $breadcrumbs->parent('admin.clients.entities.jobs.show', $client, $entity, $job);
    $breadcrumbs->push('Files', route('admin.clients.entities.jobs.files', [
        'clients' => $client,
        'entity' => $entity,
        'job' => $job
    ]));
});

// Dashboard > Clients > [Client] > Entities > [Entity] > Jobs > [Job] > Edit
Breadcrumbs::register('admin.clients.entities.jobs.edit', function($breadcrumbs, $client, $entity, $job)
{
    $breadcrumbs->parent('admin.clients.entities.jobs.show', $client, $entity, $job);
    $breadcrumbs->push('Edit', route('admin.clients.entities.jobs.edit', [
        'client' => $client,
        'entity' => $entity,
        'job' => $job
    ]));
});

// Dashboard > Clients > [Client] > Entities > [Entity] > Jobs > [Job] > Rules > Add
Breadcrumbs::register('admin.clients.entities.jobs.rules', function($breadcrumbs, $client, $entity, $job)
{
    $breadcrumbs->parent('admin.clients.entities.jobs.show', $client, $entity, $job);
    $breadcrumbs->push('Rules', '');
    $breadcrumbs->push('Add', route('admin.clients.entities.jobs.edit', [
        'client' => $client,
        'entity' => $entity,
        'job' => $job
    ]));
});

// Dashboard > Clients > [Client] > Entities > [Entity] > Jobs > [Job] > Rules > [Rule] > Edit
Breadcrumbs::register('admin.clients.entities.jobs.rules.edit', function($breadcrumbs, $client, $entity, $job, $rule)
{
    $breadcrumbs->parent('admin.clients.entities.jobs.show', $client, $entity, $job);
    $breadcrumbs->push('Rules', '');
    $breadcrumbs->push($rule, '');
    $breadcrumbs->push('Edit', route('admin.clients.entities.jobs.rules.edit', [
        'client' => $client,
        'entity' => $entity,
        'job' => $job,
        'rule' => $rule
    ]));
});


// Dashboard > Clients > [Client] > Entities > [Entity] > Jobs > [Job] > Records > [Record]
Breadcrumbs::register('admin.clients.entities.jobs.records.show', function($breadcrumbs, $client, $entity, $job, $record)
{
    $breadcrumbs->parent('admin.clients.entities.jobs.show', $client, $entity, $job);
    $breadcrumbs->push('Records', '');
    $breadcrumbs->push($record->id, route('admin.clients.entities.jobs.records.show', [
        'client' => $client,
        'entity' => $entity,
        'job' => $job,
        'record' => $record,
    ]));
});


// Dashboard > Clients > [Client] > Users
Breadcrumbs::register('admin.clients.users.index', function($breadcrumbs, $client)
{
    $breadcrumbs->parent('admin.clients.index');
    $breadcrumbs->push('Users', route('admin.clients.users.index', $client));
});


/*
|--------------------------------------------------------------------------
| Everything under the Entities Section
|--------------------------------------------------------------------------
*/

// Dashboard > Entities
Breadcrumbs::register('admin.entities.index', function($breadcrumbs)
{
    $breadcrumbs->parent('dashboard');
    $breadcrumbs->push('Entities', route('admin.entities.index'));
});

// Dashboard > Entities > Create
Breadcrumbs::register('admin.entities.create', function($breadcrumbs)
{
    $breadcrumbs->parent('admin.entities.index');
    $breadcrumbs->push('Create', route('admin.entities.create'));
});

// Dashboard > Entities > [Entity]
Breadcrumbs::register('admin.entities.show', function($breadcrumbs, $entity)
{
    $breadcrumbs->parent('admin.entities.index');
    $breadcrumbs->push($entity->name, route('admin.entities.show', $entity));
});

// Dashboard > Entities > [Entity] > Files
Breadcrumbs::register('admin.entities.files', function($breadcrumbs, $entity)
{
    $breadcrumbs->parent('admin.entities.show', $entity);
    $breadcrumbs->push('Files', route('admin.entities.files', [
        'entity' => $entity
    ]));
});

// Dashboard > Entities > [Entity] > Edit
Breadcrumbs::register('admin.entities.edit', function($breadcrumbs, $entity)
{
    $breadcrumbs->parent('admin.entities.show', $entity);
    $breadcrumbs->push('Edit', route('admin.entities.edit', $entity));
});

// Dashboard > Entities > [Entity] > Jobs > Create
Breadcrumbs::register('admin.entities.jobs.create', function($breadcrumbs, $entity)
{
    $breadcrumbs->parent('admin.entities.show', $entity);
    $breadcrumbs->push('Jobs', '');
    $breadcrumbs->push('Create', route('admin.entities.edit', [
        'entity' => $entity
    ]));
});

// Dashboard > Entities > [Entity] > Jobs > [Job]
Breadcrumbs::register('admin.entities.jobs.show', function($breadcrumbs, $entity, $job)
{
    $breadcrumbs->parent('admin.entities.show', $entity);
    $breadcrumbs->push('Jobs', '');
    $breadcrumbs->push($job->name, route('admin.entities.jobs.show', [
        'entity' => $entity,
        'job' => $job
    ]));
});

// Dashboard > Entities > [Entity] > Jobs > [Job] > Files
Breadcrumbs::register('admin.entities.jobs.files', function($breadcrumbs, $entity, $job)
{
    $breadcrumbs->parent('admin.entities.jobs.show', $entity, $job);
    $breadcrumbs->push('Files', route('admin.entities.jobs.files', [
        'entity' => $entity,
        'job' => $job
    ]));
});

// Dashboard > Entities > [Entity] > Jobs > [Job] > Edit
Breadcrumbs::register('admin.entities.jobs.edit', function($breadcrumbs, $entity, $job)
{
    $breadcrumbs->parent('admin.entities.jobs.show', $entity, $job);
    $breadcrumbs->push('Edit', route('admin.entities.jobs.edit', [
        'entity' => $entity,
        'job' => $job
    ]));
});

// Dashboard > Entities > [Entity] > Jobs > [Job] > Rules > Add
Breadcrumbs::register('admin.entities.jobs.rules', function($breadcrumbs, $entity, $job)
{
    $breadcrumbs->parent('admin.entities.jobs.show', $entity, $job);
    $breadcrumbs->push('Rules', '');
    $breadcrumbs->push('Add', route('admin.entities.jobs.edit', [
        'entity' => $entity,
        'job' => $job
    ]));
});

// Dashboard > Entities > [Entity] > Jobs > [Job] > Rules > [Rule] > Edit
Breadcrumbs::register('admin.entities.jobs.rules.edit', function($breadcrumbs, $entity, $job, $rule)
{
    $breadcrumbs->parent('admin.entities.jobs.show', $entity, $job);
    $breadcrumbs->push('Rules', '');
    $breadcrumbs->push($rule, '');
    $breadcrumbs->push('Edit', route('admin.entities.jobs.rules.edit', [
        'entity' => $entity,
        'job' => $job,
        'rule' => $rule
    ]));
});

// Dashboard > Entities > [Entity] > Jobs > [Job] > Records > [Record]
Breadcrumbs::register('admin.entities.jobs.records.show', function($breadcrumbs, $entity, $job, $record)
{
    $breadcrumbs->parent('admin.entities.jobs.show', $entity, $job);
    $breadcrumbs->push('Records', '');
    $breadcrumbs->push($record->id, route('admin.entities.jobs.records.show', [
        'entity' => $entity,
        'job' => $job,
        'record' => $record,
    ]));
});

/*
|--------------------------------------------------------------------------
| Everything under the Rounds Section
|--------------------------------------------------------------------------
*/

// Dashboard > Rounds
Breadcrumbs::register('admin.rounds.index', function($breadcrumbs)
{
    $breadcrumbs->parent('dashboard');
    $breadcrumbs->push('Rounds', route('admin.rounds.index'));
});

//Dashboard > Rounds > Map
Breadcrumbs::register('admin.rounds.map', function($breadcrumbs)
{
    $breadcrumbs->parent('admin.rounds.index');
    $breadcrumbs->push('Map', route('admin.rounds.map'));
});


// Dashboard > Rounds > Create
Breadcrumbs::register('admin.rounds.create', function($breadcrumbs)
{
    $breadcrumbs->parent('admin.rounds.index');
    $breadcrumbs->push('Create', route('admin.rounds.create'));
});

// Dashboard > Rounds > [Round]
Breadcrumbs::register('admin.rounds.show', function($breadcrumbs, $round)
{
    $breadcrumbs->parent('admin.rounds.index');
    $breadcrumbs->push($round->name, route('admin.rounds.show', $round));
});

// Dashboard > Rounds > [Round] > Files
Breadcrumbs::register('admin.rounds.files', function($breadcrumbs, $round)
{
    $breadcrumbs->parent('admin.rounds.show', $round);
    $breadcrumbs->push($round->name, route('admin.rounds.files', $round));
});




// Dashboard > Rounds > [Round] > Edit
Breadcrumbs::register('admin.rounds.edit', function($breadcrumbs, $round)
{
    $breadcrumbs->parent('admin.rounds.show', $round);
    $breadcrumbs->push('Edit', route('admin.rounds.edit', $round));
});

// Dashboard > Rounds > [Round] > Jobs > Create
Breadcrumbs::register('admin.rounds.jobs.create', function($breadcrumbs, $round)
{
    $breadcrumbs->parent('admin.rounds.show', $round);
    $breadcrumbs->push('Jobs', '');
    $breadcrumbs->push('Create', route('admin.rounds.edit', [
        'round' => $round
    ]));
});

// Dashboard > Rounds > [Round] > Jobs > [Job]
Breadcrumbs::register('admin.rounds.jobs.show', function($breadcrumbs, $round, $job)
{
    $breadcrumbs->parent('admin.rounds.show', $round);
    $breadcrumbs->push('Jobs', '');
    $breadcrumbs->push($job->name, route('admin.rounds.jobs.show', [
        'job' => $job,
        'round' => $round
    ]));
});

// Dashboard > Rounds > [Round] > Jobs > [Job] > Files
Breadcrumbs::register('admin.rounds.jobs.files', function($breadcrumbs, $round, $job)
{
    $breadcrumbs->parent('admin.rounds.jobs.show', $round, $job);
    $breadcrumbs->push('Files', route('admin.rounds.jobs.files', [
        'round' => $round,
        'job' => $job
    ]));
});

// Dashboard > Rounds > [Round] > Jobs > [Job] > Edit
Breadcrumbs::register('admin.rounds.jobs.edit', function($breadcrumbs, $round, $job)
{
    $breadcrumbs->parent('admin.rounds.jobs.show', $round, $job);
    $breadcrumbs->push('Edit', route('admin.rounds.jobs.edit', [
        'job' => $job,
        'round' => $round
    ]));
});

// Dashboard > Rounds > [Round] > Jobs > [Job] > Rules > Add
Breadcrumbs::register('admin.rounds.jobs.rules', function($breadcrumbs, $round, $job)
{
    $breadcrumbs->parent('admin.rounds.jobs.show', $round, $job);
    $breadcrumbs->push('Rules', '');
    $breadcrumbs->push('Add', route('admin.rounds.jobs.edit', [
        'round' => $round,
        'job' => $job
    ]));
});

// Dashboard > Rounds > [Round] > Jobs > [Job] > Rules > [Rule] > Edit
Breadcrumbs::register('admin.rounds.jobs.rules.edit', function($breadcrumbs, $round, $job, $rule)
{
    $breadcrumbs->parent('admin.rounds.jobs.show', $round, $job);
    $breadcrumbs->push('Rules', '');
    $breadcrumbs->push($rule, '');
    $breadcrumbs->push('Edit', route('admin.rounds.jobs.rules.edit', [
        'round' => $round,
        'job' => $job,
        'rule' => $rule
    ]));
});


// Dashboard > Rounds > [Round] > Jobs > [Job] > Records > [Record]
Breadcrumbs::register('admin.rounds.jobs.records.show', function($breadcrumbs, $round, $job, $record)
{
    $breadcrumbs->parent('admin.rounds.jobs.show', $round, $job);
    $breadcrumbs->push('Records', '');
    $breadcrumbs->push($record->id, route('admin.rounds.jobs.records.show', [
        'round' => $round,
        'job' => $job,
        'record' => $record,
    ]));
});

/*
|--------------------------------------------------------------------------
| Everything under the Jobs Section
|--------------------------------------------------------------------------
*/

// Dashboard > Jobs
Breadcrumbs::register('admin.jobs.index', function($breadcrumbs)
{
    $breadcrumbs->parent('dashboard');
    $breadcrumbs->push('Jobs', route('admin.jobs.index'));
});

// Dashboard > Jobs > Create
Breadcrumbs::register('admin.jobs.create', function($breadcrumbs)
{
    $breadcrumbs->parent('admin.jobs.index');
    $breadcrumbs->push('Create', route('admin.jobs.create'));
});

// Dashboard > Jobs > [Job]
Breadcrumbs::register('admin.jobs.show', function($breadcrumbs, $job)
{
    $breadcrumbs->parent('admin.jobs.index');
    $breadcrumbs->push($job->name, route('admin.jobs.show', $job));
});

// Dashboard > Jobs > [Job] > Files
Breadcrumbs::register('admin.jobs.files', function($breadcrumbs, $job)
{
    $breadcrumbs->parent('admin.jobs.show', $job);
    $breadcrumbs->push('Files', route('admin.jobs.files', [
        'job' => $job
    ]));
});

// Dashboard > Jobs > [Job] > Edit
Breadcrumbs::register('admin.jobs.edit', function($breadcrumbs, $job)
{
    $breadcrumbs->parent('admin.jobs.show', $job);
    $breadcrumbs->push('Edit', route('admin.jobs.edit', $job));
});

// Dashboard > Jobs > [Job] > Rules > Add
Breadcrumbs::register('admin.jobs.rules', function($breadcrumbs, $job)
{
    $breadcrumbs->parent('admin.jobs.show', $job);
    $breadcrumbs->push('Rules', '');
    $breadcrumbs->push('Add', route('admin.jobs.edit', [
        'job' => $job
    ]));
});

// Dashboard > Jobs > [Job] > Rules > [Rule] > Edit
Breadcrumbs::register('admin.jobs.rules.edit', function($breadcrumbs, $job, $rule)
{
    $breadcrumbs->parent('admin.jobs.show', $job);
    $breadcrumbs->push('Rules', '');
    $breadcrumbs->push($rule, '');
    $breadcrumbs->push('Edit', route('admin.jobs.rules.edit', [
        'job' => $job,
        'rule' => $rule
    ]));
});

// Dashboard > Jobs > [Job] > Records > [Record]
Breadcrumbs::register('admin.jobs.records.show', function($breadcrumbs, $job, $record)
{
    $breadcrumbs->parent('admin.jobs.show', $job);
    $breadcrumbs->push('Records', '');
    $breadcrumbs->push($record->id, route('admin.jobs.records.show', [
        'job' => $job,
        'record' => $record,
    ]));
});

/*
|--------------------------------------------------------------------------
| Everything under the Vendors Section
|--------------------------------------------------------------------------
*/

// Dashboard > Vendors
Breadcrumbs::register('admin.vendors.index', function($breadcrumbs)
{
    $breadcrumbs->parent('dashboard');
    $breadcrumbs->push('Vendors', route('admin.vendors.index'));
});

// Dashboard > Vendors > Create
Breadcrumbs::register('admin.vendors.create', function($breadcrumbs)
{
    $breadcrumbs->parent('admin.vendors.index');
    $breadcrumbs->push('Create', route('admin.vendors.create'));
});

// Dashboard > Vendors > [Vendor]
Breadcrumbs::register('admin.vendors.show', function($breadcrumbs, $vendor)
{
    $breadcrumbs->parent('admin.vendors.index');
    $breadcrumbs->push($vendor->user->first_name . ' ' . $vendor->user->last_name, route('admin.vendors.show', $vendor));
});

// Dashboard > Vendors > [Vendor] > Files
Breadcrumbs::register('admin.vendors.files', function($breadcrumbs, $vendor)
{
    $breadcrumbs->parent('admin.vendors.show', $vendor);
    $breadcrumbs->push('Files', route('admin.vendors.files', [
        'vendor' => $vendor
    ]));
});

// Dashboard > Vendors > [Vendor] > Edit
Breadcrumbs::register('admin.vendors.edit', function($breadcrumbs, $vendor)
{
    $breadcrumbs->parent('admin.vendors.show', $vendor);
    $breadcrumbs->push('Edit', route('admin.vendors.edit', $vendor));
});

/*
|--------------------------------------------------------------------------
| Everything under the Subcontractors Section
|--------------------------------------------------------------------------
*/
// Dashboard > Subcontractors
Breadcrumbs::register('admin.subcontractors.index', function($breadcrumbs)
{
    $breadcrumbs->parent('dashboard');
    $breadcrumbs->push('Subcontractors', route('admin.subcontractors.index'));
});

// Dashboard > Subcontractors > [Subcontractor]
Breadcrumbs::register('admin.subcontractors.show', function($breadcrumbs, $subcontractor)
{
    $breadcrumbs->parent('admin.subcontractors.index');
    $breadcrumbs->push($subcontractor->user->first_name . ' ' . $subcontractor->user->last_name, route('admin.subcontractors.show', $subcontractor));
});

// Dashboard > Subcontractors > [Subcontractor] > Edit
Breadcrumbs::register('admin.subcontractors.edit', function($breadcrumbs, $subcontractor)
{
    $breadcrumbs->parent('admin.subcontractors.show', $subcontractor);
    $breadcrumbs->push('Edit', route('admin.subcontractors.edit', $subcontractor));
});

/*
|--------------------------------------------------------------------------
| Everything under the Frequency Rules Section
|--------------------------------------------------------------------------
*/

// Dashboard > Rules
Breadcrumbs::register('admin.rules.index', function($breadcrumbs)
{
    $breadcrumbs->parent('dashboard');
    $breadcrumbs->push('Rules', route('admin.frequencies.index'));
});

// Dashboard > Rules > Create
Breadcrumbs::register('admin.rules.create', function($breadcrumbs)
{
    $breadcrumbs->parent('admin.rules.index');
    $breadcrumbs->push('Create', route('admin.frequencies.create'));
});

// Dashboard > Rules > [Rule]
Breadcrumbs::register('admin.rules.show', function($breadcrumbs, $rule)
{
    $breadcrumbs->parent('admin.rules.index');
    $breadcrumbs->push($rule->id, route('admin.vendors.show', $rule->id));
});

// Dashboard > Rules > [Rule] > Edit
Breadcrumbs::register('admin.rules.edit', function($breadcrumbs, $rule)
{
    $breadcrumbs->parent('admin.rules.show', $rule);
    $breadcrumbs->push('Edit', route('admin.rules.edit', $rule));
});

/*
|--------------------------------------------------------------------------
| Everything under the Organisations Section
|--------------------------------------------------------------------------
*/

// Dashboard > Organisations
Breadcrumbs::register('admin.organisations.index', function($breadcrumbs)
{
    $breadcrumbs->parent('dashboard');
    $breadcrumbs->push('Organisations', route('admin.organisations.index'));
});

// Dashboard > Organisations > Create
Breadcrumbs::register('admin.organisations.create', function($breadcrumbs)
{
    $breadcrumbs->parent('admin.organisations.index');
    $breadcrumbs->push('Create', route('admin.organisations.create'));
});

// Dashboard > Organisations > [Organisation]
Breadcrumbs::register('admin.organisations.show', function($breadcrumbs, $organisation)
{
    $breadcrumbs->parent('admin.organisations.index');
    $breadcrumbs->push($organisation->name, route('admin.organisations.show', $organisation->id));
});

// Dashboard > Organisations > [Organisation] > Files
Breadcrumbs::register('admin.organisations.files', function($breadcrumbs, $organisation)
{
    $breadcrumbs->parent('admin.organisations.show', $organisation);
    $breadcrumbs->push('Files', route('admin.organisations.files', [
        'organisation' => $organisation
    ]));
});

// Dashboard > Organisations > [Organisation] > Edit
Breadcrumbs::register('admin.organisations.edit', function($breadcrumbs, $organisation)
{
    $breadcrumbs->parent('admin.organisations.show', $organisation);
    $breadcrumbs->push('Edit', route('admin.organisations.edit', $organisation));
});

// Dashboard > Organisations > [Organisation] > Users
Breadcrumbs::register('admin.organisations.users.index', function($breadcrumbs, $organisation)
{
    $breadcrumbs->parent('admin.organisations.index');
    $breadcrumbs->push($organisation->name, ''); // No route because users are accessed from index page
    $breadcrumbs->push('Administrators', route('admin.organisations.users.index', $organisation));
});

// Dashboard > Organisations > [Organisation] > Users > [User]
Breadcrumbs::register('admin.organisations.users.show', function($breadcrumbs, $organisation, $user)
{
    $breadcrumbs->parent('admin.organisations.users.index', $organisation);
    $breadcrumbs->push($user->first_name . ' ' . $user->last_name, route('admin.organisations.users.show', [
        'organisation' => $organisation,
        'user' => $user
    ]));
});

// Dashboard > Organisations > [Organisation] > Users > [User] > Edit
Breadcrumbs::register('admin.organisations.users.edit', function($breadcrumbs, $organisation, $user)
{
    $breadcrumbs->parent('admin.organisations.users.show', $organisation, $user);
    $breadcrumbs->push('Edit', route('admin.organisations.users.edit', [
        'organisation' => $organisation,
        'user' => $user
    ]));
});

// Dashboard > Organisations > [Organisation] > Companies > Create
Breadcrumbs::register('admin.organisations.companies.create', function($breadcrumbs, $organisation)
{
    $breadcrumbs->parent('admin.organisations.show', $organisation);
    $breadcrumbs->push('Companies', '');
    $breadcrumbs->push('Create', route('admin.companies.create', $organisation));
});

// Dashboard > Organisations > [Organisation] > Companies > [Company]
Breadcrumbs::register('admin.organisations.companies.show', function($breadcrumbs, $organisation, $company)
{
    $breadcrumbs->parent('admin.organisations.show', $organisation);
    $breadcrumbs->push('Companies', '');
    $breadcrumbs->push($company->name, route('admin.companies.show', [
        'organisation' => $organisation,
        'company' => $company
        ]));
});

// Dashboard > Organisations > [Organisation] > Companies > [Company] > Files
Breadcrumbs::register('admin.organisations.companies.files', function($breadcrumbs, $organisation, $company)
{
    $breadcrumbs->parent('admin.organisations.companies.show', $organisation, $company);
    $breadcrumbs->push('Files', route('admin.companies.files', [
        'organisation' => $organisation,
        'company' => $company
    ]));
});

// Dashboard > Organisations > [Organisation] > Companies > [Company] > Edit
Breadcrumbs::register('admin.organisations.companies.edit', function($breadcrumbs, $organisation, $company)
{
    $breadcrumbs->parent('admin.organisations.companies.show', $organisation, $company);
    $breadcrumbs->push('Edit', route('admin.companies.edit', [
        'organisation' => $organisation,
        'company' => $company
        ]));
});

// Dashboard > Organisations > [Organisation] > Companies > [Company] > Managers
Breadcrumbs::register('admin.organisations.companies.users.index', function($breadcrumbs, $organisation, $company)
{
    $breadcrumbs->parent('admin.organisations.companies.show', $organisation, $company);
    $breadcrumbs->push('Managers', route('admin.organisations.users.index', $organisation));
});

// Dashboard > Organisations > [Organisation] > Companies > [Company] > Managers > [Manager]
Breadcrumbs::register('admin.organisations.companies.users.show', function($breadcrumbs, $organisation, $company, $user)
{
    $breadcrumbs->parent('admin.organisations.companies.users.index', $organisation, $company);
    $breadcrumbs->push($user->first_name . ' ' . $user->last_name, route('admin.companies.users.show', [
        'organisation' => $organisation,
        'comapny' => $company,
        'user' => $user
    ]));
});

// Dashboard > Organisations > [Organisation] > Users > [User] > Edit
Breadcrumbs::register('admin.organisations.companies.users.edit', function($breadcrumbs, $organisation, $company, $user)
{
    $breadcrumbs->parent('admin.organisations.companies.users.show', $organisation, $company, $user);
    $breadcrumbs->push('Edit', route('admin.companies.users.edit', [
        'organisation' => $organisation,
        'company' => $company,
        'user' => $user
    ]));
});

// Dashboard > Users
Breadcrumbs::register('admin.users.index', function($breadcrumbs)
{
    $breadcrumbs->parent('dashboard');
    $breadcrumbs->push('Users', redirect('users'));
});

// Dashboard > S
Breadcrumbs::register('admin.questions', function($breadcrumbs)
{
    $breadcrumbs->parent('dashboard');
    $breadcrumbs->push('Review Questions', redirect('settings/questions'));
});

// Dashboard > Vendors Queue
Breadcrumbs::register('admin.vendors.vendor_queues.index', function($breadcrumbs)
{
    $breadcrumbs->parent('admin.vendors.index');
    $breadcrumbs->push('Vendors Queue', route('admin.v2.companies.vendor_queues.index', ['company' => auth()->user()->companyChoice->company_id]));
});

// Dashboard > Vendors Queue > Create
Breadcrumbs::register('admin.vendors.vendor_queues.create', function($breadcrumbs)
{
    $breadcrumbs->parent('admin.vendors.vendor_queues.index');
    $breadcrumbs->push('Create', route('admin.v2.companies.vendor_queues.create', ['company' => auth()->user()->companyChoice->company_id]));
});
// Dashboard > Month End Process
Breadcrumbs::register('admin.monthends.index', function($breadcrumbs)
{
    $breadcrumbs->parent('dashboard');
    $breadcrumbs->push('Month End Process', route('admin.vendors.index'));
});