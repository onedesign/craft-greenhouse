# greenhouse-jobs plugin for Craft CMS 4.x or 5.x

API integration with greenhouse.io

## Requirements

This plugin requires Craft CMS 4.0.0 or later, or 5.0.0 or later, and PHP 8.2 or later.

## Installation

To install the plugin, follow these instructions.

1. Add the following to your project's `composer.json` file:

```json
{
  "repositories": [
    {
      "type": "composer",
      "url": "https://onedesign.repo.repman.io"
    }
  ]
}
```

2.  Open your terminal and go to your Craft project:

        `cd /path/to/project`

3.  Then tell Composer to load the plugin:

        `composer require onedesign/greenhouse-jobs`

4.  When prompted, enter the username and token saved in 1Password under "Repman."

5.  Then tell Craft to install the plugin:

        `php craft plugin/install onedesign/greenhouse-jobs`

## greenhouse-jobs Overview

This plugin provides a simple way to integrate with the Greenhouse.io API to pull in job listings in Craft templates.

## Configuring greenhouse-jobs

Include the relevant Greenhouse tokens either in your `.env` file or in a Craft field.

## Using greenhouse-jobs

Use one of the four variables provided to display either a single job, a list of jobs, a list departments and their jobs, or a single department and its jobs.

```twig
{% set job = craft.greenhouse.getJob('job_board_token', 'jobId') %}
{% set jobs = craft.greenhouse.list('job_board_token') %}
{% set departments = craft.greenhouse.departments('job_board_token') %}
{% set department = craft.greenhouse.getDepartment('job_board_token', 'departmentId') %}
```

If you're including the job board token as an environment variable, your template code will look like this:

```twig
{% set jobs = craft.greenhouse.list(getenv("GREENHOUSE_JOB_BOARD_TOKEN")) %}
```

If you're including the job board token as a value stored in a craft field:

```twig
{% set jobBoardToken = entry.greenhouseJobBoardToken %}
{% set jobs = craft.greenhouse.list(jobBoardToken) %}
```

## Deploying on Servd

If the project is hosted on Servd, you need to add a key to the project's settings.

1. Go to Project Settings > Build & Deploy
1. Under Composer Auth, select `HTTP Basic Auth`
1. Under Domain, enter `onedesign.repo.repman.io`
1. Under Username, enter `token`
1. Under password, enter the auth token saved in 1Password under "Repman"

## greenhouse-jobs Roadmap

Some things to do, and ideas for potential features:

- Convert to a module

Brought to you by [One Design](https://github.com/onedesign)
