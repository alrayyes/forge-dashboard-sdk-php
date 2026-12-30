# ForgeDashboardGenerated

Aggregates every repository the configured GitHub and Forgejo accounts
have write access to into one read-only view: open pull requests (with
CI status), open issues, and per-forge reachability. The backend holds
both forges' credentials; the frontend only ever calls the endpoints
below.

A request body is capped at 1 MiB, except the forges' own webhook
deliveries (5 MiB). A body whose declared length is over the cap is
answered `413` with an `Error` before it is read; one with no declared
length is cut off at the cap and answered as an invalid body.

## Request ids

Every answer under `/api`, an error included, carries an `X-Request-Id`
header, and the server's request log line for it repeats the id as
`request_id`. A caller may send its own `X-Request-Id` of up to 64
letters, digits, `-` or `_`, and the server keeps it. Anything else is
replaced with a new id, never echoed back. The header is defined once as
`components.headers.XRequestId`. It names the dashboard's own
request: `requestId` on `ActionError` is the forge's id for the call that
failed.

## Versioning

Every operation below lives under `/api/v1`. A breaking change (a
removed or renamed field, route or status, a tighter rule) may go into
`/api/v1` in place, and the commit that makes it is marked with `!`, so
the release notes name it. `info.version` is this contract's own
version number, separate from the `v1` in the path.

Three things stay outside the version because something else holds
their address: `/healthz` and `/readyz` (orchestrators poll them), the
forges' webhook routes under `/api/webhooks/` (each forge keeps the URL
it was registered with), and `GET /api/version`, which says which major
versions the running server speaks.


For more information, please visit [https://github.com/alrayyes/forge-dashboard](https://github.com/alrayyes/forge-dashboard).

## Installation & Usage

### Requirements

PHP 8.1 and later.

### Composer

To install the bindings via [Composer](https://getcomposer.org/), add the following to `composer.json`:

```json
{
  "repositories": [
    {
      "type": "vcs",
      "url": "https://github.com/GIT_USER_ID/GIT_REPO_ID.git"
    }
  ],
  "require": {
    "GIT_USER_ID/GIT_REPO_ID": "*@dev"
  }
}
```

Then run `composer install`

### Manual Installation

Download the files and include `autoload.php`:

```php
<?php
require_once('/path/to/ForgeDashboardGenerated/vendor/autoload.php');
```

## Getting Started

Please follow the [installation procedure](#installation--usage) and then run the following:

```php
<?php
require_once(__DIR__ . '/vendor/autoload.php');




$apiInstance = new ForgeDashboard\Generated\Api\AuthApi(
    // If you want use custom http client, pass your client which implements `GuzzleHttp\ClientInterface`.
    // This is optional, `GuzzleHttp\Client` will be used as default.
    new GuzzleHttp\Client()
);
$forge = 'forge_example'; // string
$auth_o_auth_begin_request = new \ForgeDashboard\Generated\Model\AuthOAuthBeginRequest(); // \ForgeDashboard\Generated\Model\AuthOAuthBeginRequest

try {
    $result = $apiInstance->beginAuthOAuth($forge, $auth_o_auth_begin_request);
    print_r($result);
} catch (Exception $e) {
    echo 'Exception when calling AuthApi->beginAuthOAuth: ', $e->getMessage(), PHP_EOL;
}

```

## API Endpoints

All URIs are relative to *https://localhost:8080*

Class | Method | HTTP request | Description
------------ | ------------- | ------------- | -------------
*AuthApi* | [**beginAuthOAuth**](docs/Api/AuthApi.md#beginauthoauth) | **POST** /api/v1/auth/oauth/{forge}/begin | Start signing in with a connected forge account
*AuthApi* | [**getAuthMethods**](docs/Api/AuthApi.md#getauthmethods) | **GET** /api/v1/auth/methods | Which ways of signing in the login page can offer
*AuthApi* | [**getSession**](docs/Api/AuthApi.md#getsession) | **GET** /api/v1/auth/session | Who, if anyone, the current session cookie belongs to
*DashboardApi* | [**closeMilestone**](docs/Api/DashboardApi.md#closemilestone) | **POST** /api/v1/milestones/close | Close one milestone, on the signed-in user&#39;s behalf
*DashboardApi* | [**disableAutoUpdateBranch**](docs/Api/DashboardApi.md#disableautoupdatebranch) | **POST** /api/v1/repos/auto-update-branch/disable | Turn off automatic branch updates for one tracked repo
*DashboardApi* | [**disableRebaseBots**](docs/Api/DashboardApi.md#disablerebasebots) | **POST** /api/v1/repos/rebase-bots/disable | Stop rebasing Dependabot and Renovate pull requests for one tracked repo
*DashboardApi* | [**enableAutoUpdateBranch**](docs/Api/DashboardApi.md#enableautoupdatebranch) | **POST** /api/v1/repos/auto-update-branch/enable | Turn on automatic branch updates for one tracked repo
*DashboardApi* | [**enableRebaseBots**](docs/Api/DashboardApi.md#enablerebasebots) | **POST** /api/v1/repos/rebase-bots/enable | Rebase Dependabot and Renovate pull requests for one tracked repo
*DashboardApi* | [**getActionsAllowance**](docs/Api/DashboardApi.md#getactionsallowance) | **GET** /api/v1/actions-allowance | What is left of this month&#39;s included GitHub Actions use
*DashboardApi* | [**getCheckLog**](docs/Api/DashboardApi.md#getchecklog) | **GET** /api/v1/checks/log | Read the output of one CI job, on demand
*DashboardApi* | [**getDashboard**](docs/Api/DashboardApi.md#getdashboard) | **GET** /api/v1/dashboard | The aggregated view
*DashboardApi* | [**getDeploymentHistory**](docs/Api/DashboardApi.md#getdeploymenthistory) | **GET** /api/v1/environments/deployments | List one environment&#39;s recent deployments, on demand
*DashboardApi* | [**getDeploymentRunChecks**](docs/Api/DashboardApi.md#getdeploymentrunchecks) | **GET** /api/v1/checks/deployment-run/checks | List every job of the run behind a deployment, on demand
*DashboardApi* | [**getForgeApiStats**](docs/Api/DashboardApi.md#getforgeapistats) | **GET** /api/v1/stats/forge-api | How many forge API calls the dashboard has spent, and on what
*DashboardApi* | [**getIssueDetails**](docs/Api/DashboardApi.md#getissuedetails) | **GET** /api/v1/issues/details | Read an issue&#39;s description, comments and reactions, on demand
*DashboardApi* | [**getMainBranches**](docs/Api/DashboardApi.md#getmainbranches) | **GET** /api/v1/main-branches | The CI status of every tracked repository&#39;s default branch
*DashboardApi* | [**getMemoryStats**](docs/Api/DashboardApi.md#getmemorystats) | **GET** /api/v1/stats/memory | What the server holds in memory
*DashboardApi* | [**getMilestoneIssues**](docs/Api/DashboardApi.md#getmilestoneissues) | **GET** /api/v1/milestones/{forge}/{owner}/{repo}/{number}/issues | Read one milestone&#39;s issues, open and closed, on demand
*DashboardApi* | [**getReferenceStates**](docs/Api/DashboardApi.md#getreferencestates) | **POST** /api/v1/references/states | Read what the dashboard already knows of the state of many issues and pull requests
*DashboardApi* | [**getReleaseDetails**](docs/Api/DashboardApi.md#getreleasedetails) | **GET** /api/v1/releases/details | Read a published release&#39;s title and notes, on demand
*DashboardApi* | [**getScheduledRunChecks**](docs/Api/DashboardApi.md#getscheduledrunchecks) | **GET** /api/v1/checks/scheduled-run/checks | List every job of a workflow&#39;s last scheduled run, on demand
*DashboardApi* | [**getScheduledRunFailedJobs**](docs/Api/DashboardApi.md#getscheduledrunfailedjobs) | **GET** /api/v1/checks/scheduled-run | List the failed jobs of a failed scheduled run, on demand
*DashboardApi* | [**getScheduledWorkflows**](docs/Api/DashboardApi.md#getscheduledworkflows) | **GET** /api/v1/scheduled-workflows | List every scheduled workflow with its last and next run
*DashboardApi* | [**getServerEventFacets**](docs/Api/DashboardApi.md#getservereventfacets) | **GET** /api/v1/server-events/facets | What each filter of the server events would keep
*DashboardApi* | [**getWebhookFactStats**](docs/Api/DashboardApi.md#getwebhookfactstats) | **GET** /api/v1/stats/webhook-facts | How often reads agreed and differed with webhook facts
*DashboardApi* | [**ignoreRepo**](docs/Api/DashboardApi.md#ignorerepo) | **POST** /api/v1/repos/ignore | Hide one tracked repo&#39;s pull requests, issues, or both from the dashboard and Insights
*DashboardApi* | [**listAdvisories**](docs/Api/DashboardApi.md#listadvisories) | **GET** /api/v1/main-branches/advisories | List a repository&#39;s open dependency advisories in full, on demand
*DashboardApi* | [**listClosedIssues**](docs/Api/DashboardApi.md#listclosedissues) | **GET** /api/v1/issues/closed | List the issues closed in the last 90 days
*DashboardApi* | [**listClosedPullRequests**](docs/Api/DashboardApi.md#listclosedpullrequests) | **GET** /api/v1/pull-requests/closed | List the pull requests closed in the last 90 days
*DashboardApi* | [**listForgeNotifications**](docs/Api/DashboardApi.md#listforgenotifications) | **GET** /api/v1/forge-notifications | The unread forge notifications that need the account
*DashboardApi* | [**listMilestones**](docs/Api/DashboardApi.md#listmilestones) | **GET** /api/v1/milestones | List the milestones of every repository, open and closed
*DashboardApi* | [**listReleases**](docs/Api/DashboardApi.md#listreleases) | **GET** /api/v1/releases | List the published releases of every repository
*DashboardApi* | [**listServerEvents**](docs/Api/DashboardApi.md#listserverevents) | **GET** /api/v1/server-events | What the server did, newest page first
*DashboardApi* | [**refreshDashboard**](docs/Api/DashboardApi.md#refreshdashboard) | **POST** /api/v1/dashboard/refresh | Trigger an immediate refresh of the signed-in user&#39;s own dashboard
*DashboardApi* | [**reopenMilestone**](docs/Api/DashboardApi.md#reopenmilestone) | **POST** /api/v1/milestones/reopen | Reopen one closed milestone, on the signed-in user&#39;s behalf
*DashboardApi* | [**rerunMainBranchChecks**](docs/Api/DashboardApi.md#rerunmainbranchchecks) | **POST** /api/v1/main-branches/rerun-checks | Rerun only the failed jobs of a repository&#39;s default-branch pipeline, on the signed-in user&#39;s behalf
*DashboardApi* | [**rerunScheduledRunChecks**](docs/Api/DashboardApi.md#rerunscheduledrunchecks) | **POST** /api/v1/scheduled-workflows/rerun-checks | Rerun the failed jobs of a failed scheduled run, on the signed-in user&#39;s behalf
*DashboardApi* | [**setPageAutoUpdate**](docs/Api/DashboardApi.md#setpageautoupdate) | **PUT** /api/v1/pull-requests/auto-update/pages | Keep every pull request on one page up to date
*DashboardApi* | [**setRepoDefault**](docs/Api/DashboardApi.md#setrepodefault) | **PUT** /api/v1/repos/defaults | Set the default for one per-repo automation control
*DashboardApi* | [**unignoreRepo**](docs/Api/DashboardApi.md#unignorerepo) | **POST** /api/v1/repos/unignore | Stop ignoring one tracked repo
*HealthApi* | [**getStatus**](docs/Api/HealthApi.md#getstatus) | **GET** /api/v1/status | Whether the service is starting, ready or stopping
*HealthApi* | [**getVersion**](docs/Api/HealthApi.md#getversion) | **GET** /api/version | The running server&#39;s own version
*IssuesApi* | [**closeIssue**](docs/Api/IssuesApi.md#closeissue) | **POST** /api/v1/issues/close | Close one issue, on the signed-in user&#39;s behalf
*IssuesApi* | [**commentOnIssue**](docs/Api/IssuesApi.md#commentonissue) | **POST** /api/v1/issues/comment | Post a comment on one issue, on the signed-in user&#39;s behalf
*IssuesApi* | [**reopenIssue**](docs/Api/IssuesApi.md#reopenissue) | **POST** /api/v1/issues/reopen | Reopen one issue that was closed, on the signed-in user&#39;s behalf
*MergeStackJobsApi* | [**getMergeStackJob**](docs/Api/MergeStackJobsApi.md#getmergestackjob) | **GET** /api/v1/merge-stack-jobs/{id} | Read a merge-stack job
*MergeStackJobsApi* | [**startMergeStackJob**](docs/Api/MergeStackJobsApi.md#startmergestackjob) | **POST** /api/v1/merge-stack-jobs | Merge a stack of pull requests, bottom first
*PullRequestsApi* | [**cancelPullRequestAutoMerge**](docs/Api/PullRequestsApi.md#cancelpullrequestautomerge) | **POST** /api/v1/pull-requests/auto-merge/cancel | Cancel auto-merge on a pull request, on the signed-in user&#39;s behalf
*PullRequestsApi* | [**cancelPullRequestBotRebase**](docs/Api/PullRequestsApi.md#cancelpullrequestbotrebase) | **POST** /api/v1/pull-requests/bot-rebase/cancel | Withdraw a rebase asked of a dependency bot, on the signed-in user&#39;s behalf
*PullRequestsApi* | [**cancelWorkflowRun**](docs/Api/PullRequestsApi.md#cancelworkflowrun) | **POST** /api/v1/checks/cancel-run | Cancel one running or queued Actions workflow run, on the signed-in user&#39;s behalf
*PullRequestsApi* | [**closePullRequest**](docs/Api/PullRequestsApi.md#closepullrequest) | **POST** /api/v1/pull-requests/close | Close one pull request without merging it, on the signed-in user&#39;s behalf
*PullRequestsApi* | [**enablePullRequestAutoMerge**](docs/Api/PullRequestsApi.md#enablepullrequestautomerge) | **POST** /api/v1/pull-requests/auto-merge | Arm auto-merge on a pull request, on the signed-in user&#39;s behalf
*PullRequestsApi* | [**getPullRequestChecks**](docs/Api/PullRequestsApi.md#getpullrequestchecks) | **GET** /api/v1/pull-requests/checks | Read a pull request&#39;s checks, or the copy the server kept of the last read
*PullRequestsApi* | [**getPullRequestDetails**](docs/Api/PullRequestsApi.md#getpullrequestdetails) | **GET** /api/v1/pull-requests/details | Read a pull request&#39;s description, comments and reactions, on demand
*PullRequestsApi* | [**getPullRequestMergeState**](docs/Api/PullRequestsApi.md#getpullrequestmergestate) | **GET** /api/v1/pull-requests/merge-state | Say why a pull request is on a wait chip
*PullRequestsApi* | [**getPullRequestRerunnable**](docs/Api/PullRequestsApi.md#getpullrequestrerunnable) | **GET** /api/v1/pull-requests/rerunnable | Say whether Rerun failed checks would find a job on one pull request, without rerunning anything
*PullRequestsApi* | [**hidePullRequest**](docs/Api/PullRequestsApi.md#hidepullrequest) | **POST** /api/v1/pull-requests/hide | Hide one pull request from the signed-in user&#39;s dashboard
*PullRequestsApi* | [**listRunnableWorkflows**](docs/Api/PullRequestsApi.md#listrunnableworkflows) | **GET** /api/v1/workflows | List a repository&#39;s workflows that can be run by hand
*PullRequestsApi* | [**mergePullRequest**](docs/Api/PullRequestsApi.md#mergepullrequest) | **POST** /api/v1/pull-requests/merge | Merge one pull request, on the signed-in user&#39;s behalf
*PullRequestsApi* | [**postPullRequestBotRebase**](docs/Api/PullRequestsApi.md#postpullrequestbotrebase) | **POST** /api/v1/pull-requests/bot-rebase | Ask the dependency bot that opened a pull request to rebase it or recreate it, on the signed-in user&#39;s behalf
*PullRequestsApi* | [**reopenPullRequest**](docs/Api/PullRequestsApi.md#reopenpullrequest) | **POST** /api/v1/pull-requests/reopen | Reopen one pull request that was closed without merging, on the signed-in user&#39;s behalf
*PullRequestsApi* | [**rerunPullRequestChecks**](docs/Api/PullRequestsApi.md#rerunpullrequestchecks) | **POST** /api/v1/pull-requests/rerun-checks | Rerun only the failed jobs of one pull request&#39;s checks, on the signed-in user&#39;s behalf
*PullRequestsApi* | [**retryPullRequestAutoUpdate**](docs/Api/PullRequestsApi.md#retrypullrequestautoupdate) | **POST** /api/v1/pull-requests/auto-update/retry | Retry a failed automatic branch update
*PullRequestsApi* | [**runWorkflow**](docs/Api/PullRequestsApi.md#runworkflow) | **POST** /api/v1/workflows/run | Run a workflow by hand, on the signed-in user&#39;s behalf
*PullRequestsApi* | [**setPullRequestAutoUpdate**](docs/Api/PullRequestsApi.md#setpullrequestautoupdate) | **POST** /api/v1/pull-requests/auto-update | Turn the automatic branch update on or off for one pull request
*PullRequestsApi* | [**unhidePullRequest**](docs/Api/PullRequestsApi.md#unhidepullrequest) | **POST** /api/v1/pull-requests/unhide | Bring a hidden pull request back onto the signed-in user&#39;s dashboard
*PullRequestsApi* | [**updatePullRequestBranch**](docs/Api/PullRequestsApi.md#updatepullrequestbranch) | **POST** /api/v1/pull-requests/update-branch | Bring one pull request&#39;s branch up to date with its base, on the signed-in user&#39;s behalf
*QueuedActionsApi* | [**cancelQueuedAction**](docs/Api/QueuedActionsApi.md#cancelqueuedaction) | **DELETE** /api/v1/queued-actions/{id} | Cancel a queued action, or clear a finished one from the list
*QueuedActionsApi* | [**listQueuedActions**](docs/Api/QueuedActionsApi.md#listqueuedactions) | **GET** /api/v1/queued-actions | List the signed-in user&#39;s queued actions, waiting and recently finished
*QueuedActionsApi* | [**queueAction**](docs/Api/QueuedActionsApi.md#queueaction) | **POST** /api/v1/queued-actions | Queue a safe action to run when a rate-limited forge resets
*SettingsApi* | [**disconnectGitHub**](docs/Api/SettingsApi.md#disconnectgithub) | **DELETE** /api/v1/connections/github | Unlink the GitHub account
*SettingsApi* | [**finishGitHubAppManifest**](docs/Api/SettingsApi.md#finishgithubappmanifest) | **GET** /api/v1/connections/github/app/created | GitHub&#39;s redirect back after the app is created
*SettingsApi* | [**finishGitHubConnection**](docs/Api/SettingsApi.md#finishgithubconnection) | **GET** /api/v1/connections/github/callback | GitHub&#39;s redirect back after consent
*SettingsApi* | [**finishGitHubInstallation**](docs/Api/SettingsApi.md#finishgithubinstallation) | **GET** /api/v1/connections/github/installed | GitHub&#39;s redirect back after the App is installed or changed
*SettingsApi* | [**getGitHubApp**](docs/Api/SettingsApi.md#getgithubapp) | **GET** /api/v1/connections/github/app | The GitHub App in effect
*SettingsApi* | [**getSettings**](docs/Api/SettingsApi.md#getsettings) | **GET** /api/v1/settings | The signed-in user&#39;s own forge configuration
*SettingsApi* | [**getSettingsSummary**](docs/Api/SettingsApi.md#getsettingssummary) | **GET** /api/v1/settings/summary | The signed-in user&#39;s settings, read without side effects
*SettingsApi* | [**getSetup**](docs/Api/SettingsApi.md#getsetup) | **GET** /api/v1/setup | What the first-login setup page needs to draw itself
*SettingsApi* | [**removeGitHubApp**](docs/Api/SettingsApi.md#removegithubapp) | **DELETE** /api/v1/connections/github/app | Remove the app saved in the board
*SettingsApi* | [**saveGitHubApp**](docs/Api/SettingsApi.md#savegithubapp) | **PUT** /api/v1/connections/github/app | Save a GitHub App entered by hand
*SettingsApi* | [**setInstallationShowOnBoard**](docs/Api/SettingsApi.md#setinstallationshowonboard) | **PUT** /api/v1/settings/installations/{id} | Show a saved GitHub App installation on the board, or hide it
*SettingsApi* | [**startGitHubAppManifest**](docs/Api/SettingsApi.md#startgithubappmanifest) | **POST** /api/v1/connections/github/app/manifest | Start creating the GitHub App with GitHub&#39;s manifest flow
*SettingsApi* | [**startGitHubConnection**](docs/Api/SettingsApi.md#startgithubconnection) | **POST** /api/v1/connections/github | Start linking a GitHub account through the GitHub App
*SettingsApi* | [**verifyForgejoInstance**](docs/Api/SettingsApi.md#verifyforgejoinstance) | **POST** /api/v1/setup/forgejo-instance | Check that an address is a reachable Forgejo

## Models

- [ActionError](docs/Model/ActionError.md)
- [ActionLock](docs/Model/ActionLock.md)
- [ActionsAllowance](docs/Model/ActionsAllowance.md)
- [ActionsAllowanceAccount](docs/Model/ActionsAllowanceAccount.md)
- [Advisories](docs/Model/Advisories.md)
- [AdvisoryCVSS](docs/Model/AdvisoryCVSS.md)
- [AdvisoryEPSS](docs/Model/AdvisoryEPSS.md)
- [AdvisoryItem](docs/Model/AdvisoryItem.md)
- [AdvisoryList](docs/Model/AdvisoryList.md)
- [AdvisoryReason](docs/Model/AdvisoryReason.md)
- [AdvisorySeverity](docs/Model/AdvisorySeverity.md)
- [AdvisoryState](docs/Model/AdvisoryState.md)
- [AdvisoryWeakness](docs/Model/AdvisoryWeakness.md)
- [AllowedAction](docs/Model/AllowedAction.md)
- [AllowedActionBlocked](docs/Model/AllowedActionBlocked.md)
- [Approval](docs/Model/Approval.md)
- [ApprovalRun](docs/Model/ApprovalRun.md)
- [ApprovalWait](docs/Model/ApprovalWait.md)
- [AuthMethodForge](docs/Model/AuthMethodForge.md)
- [AuthMethods](docs/Model/AuthMethods.md)
- [AuthOAuthBeginRequest](docs/Model/AuthOAuthBeginRequest.md)
- [AuthOAuthBeginResponse](docs/Model/AuthOAuthBeginResponse.md)
- [AutoMergeStatus](docs/Model/AutoMergeStatus.md)
- [AutoMergedPullRequest](docs/Model/AutoMergedPullRequest.md)
- [AutoUpdate](docs/Model/AutoUpdate.md)
- [AutoUpdateFailure](docs/Model/AutoUpdateFailure.md)
- [AutoUpdateUnavailable](docs/Model/AutoUpdateUnavailable.md)
- [BlockedBy](docs/Model/BlockedBy.md)
- [Blocker](docs/Model/Blocker.md)
- [BotRequest](docs/Model/BotRequest.md)
- [BranchDeletion](docs/Model/BranchDeletion.md)
- [CIStatus](docs/Model/CIStatus.md)
- [CancelRunRequest](docs/Model/CancelRunRequest.md)
- [Check](docs/Model/Check.md)
- [CheckCounts](docs/Model/CheckCounts.md)
- [CheckLog](docs/Model/CheckLog.md)
- [CheckLogAvailability](docs/Model/CheckLogAvailability.md)
- [CheckStatus](docs/Model/CheckStatus.md)
- [ClosedIssue](docs/Model/ClosedIssue.md)
- [ClosedIssues](docs/Model/ClosedIssues.md)
- [ClosedPullRequest](docs/Model/ClosedPullRequest.md)
- [ClosedPullRequests](docs/Model/ClosedPullRequests.md)
- [ClosingIssue](docs/Model/ClosingIssue.md)
- [ConnectedForge](docs/Model/ConnectedForge.md)
- [ConnectionAuthorizeResponse](docs/Model/ConnectionAuthorizeResponse.md)
- [CountsByKind](docs/Model/CountsByKind.md)
- [Dashboard](docs/Model/Dashboard.md)
- [DeploymentAttempt](docs/Model/DeploymentAttempt.md)
- [DeploymentHistory](docs/Model/DeploymentHistory.md)
- [DeploymentHistoryEntry](docs/Model/DeploymentHistoryEntry.md)
- [DeploymentRunChecks](docs/Model/DeploymentRunChecks.md)
- [DeploymentRunChecksRun](docs/Model/DeploymentRunChecksRun.md)
- [DetailsBody](docs/Model/DetailsBody.md)
- [DetailsComment](docs/Model/DetailsComment.md)
- [DetailsStale](docs/Model/DetailsStale.md)
- [DisconnectGitHub200Response](docs/Model/DisconnectGitHub200Response.md)
- [DiskCache](docs/Model/DiskCache.md)
- [Environment](docs/Model/Environment.md)
- [EnvironmentDeployment](docs/Model/EnvironmentDeployment.md)
- [EnvironmentDeploymentActor](docs/Model/EnvironmentDeploymentActor.md)
- [Environments](docs/Model/Environments.md)
- [Error](docs/Model/Error.md)
- [FacetCountsInner](docs/Model/FacetCountsInner.md)
- [FailedInstallation](docs/Model/FailedInstallation.md)
- [FailedJob](docs/Model/FailedJob.md)
- [FinishedDeployment](docs/Model/FinishedDeployment.md)
- [Forge](docs/Model/Forge.md)
- [ForgeApiBucket](docs/Model/ForgeApiBucket.md)
- [ForgeApiBudget](docs/Model/ForgeApiBudget.md)
- [ForgeApiStats](docs/Model/ForgeApiStats.md)
- [ForgeCapabilities](docs/Model/ForgeCapabilities.md)
- [ForgeErrorKind](docs/Model/ForgeErrorKind.md)
- [ForgeFailure](docs/Model/ForgeFailure.md)
- [ForgeHealth](docs/Model/ForgeHealth.md)
- [ForgeHealthBlocksInner](docs/Model/ForgeHealthBlocksInner.md)
- [ForgeNotification](docs/Model/ForgeNotification.md)
- [ForgeNotifications](docs/Model/ForgeNotifications.md)
- [ForgejoInstanceCheck](docs/Model/ForgejoInstanceCheck.md)
- [GetPullRequestRerunnable200Response](docs/Model/GetPullRequestRerunnable200Response.md)
- [GitHubApp](docs/Model/GitHubApp.md)
- [GitHubAppChange](docs/Model/GitHubAppChange.md)
- [GitHubAppInput](docs/Model/GitHubAppInput.md)
- [GitHubAppInstallation](docs/Model/GitHubAppInstallation.md)
- [GitHubAppManifestRequest](docs/Model/GitHubAppManifestRequest.md)
- [GitHubAppManifestStart](docs/Model/GitHubAppManifestStart.md)
- [GitHubAppPermission](docs/Model/GitHubAppPermission.md)
- [GitHubAppReplacement](docs/Model/GitHubAppReplacement.md)
- [GitHubAppStatus](docs/Model/GitHubAppStatus.md)
- [GitHubAppStatusUrls](docs/Model/GitHubAppStatusUrls.md)
- [HiddenDraftCounts](docs/Model/HiddenDraftCounts.md)
- [HiddenDraftsByKind](docs/Model/HiddenDraftsByKind.md)
- [InactiveSchedule](docs/Model/InactiveSchedule.md)
- [InstallationShowRequest](docs/Model/InstallationShowRequest.md)
- [InstallationShowResponse](docs/Model/InstallationShowResponse.md)
- [Issue](docs/Model/Issue.md)
- [IssueActionRequest](docs/Model/IssueActionRequest.md)
- [IssueCloseRequest](docs/Model/IssueCloseRequest.md)
- [IssueCommentRequest](docs/Model/IssueCommentRequest.md)
- [IssueDetails](docs/Model/IssueDetails.md)
- [IssueLink](docs/Model/IssueLink.md)
- [IssuePullRequest](docs/Model/IssuePullRequest.md)
- [IssueRelation](docs/Model/IssueRelation.md)
- [IssueState](docs/Model/IssueState.md)
- [ItemReference](docs/Model/ItemReference.md)
- [Label](docs/Model/Label.md)
- [LinkedPullRequest](docs/Model/LinkedPullRequest.md)
- [ListedMilestone](docs/Model/ListedMilestone.md)
- [MainBranch](docs/Model/MainBranch.md)
- [MainBranchCommit](docs/Model/MainBranchCommit.md)
- [MainBranchDeployment](docs/Model/MainBranchDeployment.md)
- [MainBranchDeploymentLive](docs/Model/MainBranchDeploymentLive.md)
- [MainBranchRelease](docs/Model/MainBranchRelease.md)
- [MainBranchRerunRequest](docs/Model/MainBranchRerunRequest.md)
- [MainBranchRun](docs/Model/MainBranchRun.md)
- [MainBranchStatus](docs/Model/MainBranchStatus.md)
- [MainBranchUnreleased](docs/Model/MainBranchUnreleased.md)
- [MainBranches](docs/Model/MainBranches.md)
- [MemoryOwner](docs/Model/MemoryOwner.md)
- [MemoryRuntime](docs/Model/MemoryRuntime.md)
- [MemoryStats](docs/Model/MemoryStats.md)
- [MentionedIssue](docs/Model/MentionedIssue.md)
- [MergeFacts](docs/Model/MergeFacts.md)
- [MergeQueuePlace](docs/Model/MergeQueuePlace.md)
- [MergeStackJob](docs/Model/MergeStackJob.md)
- [MergeStackJobRequest](docs/Model/MergeStackJobRequest.md)
- [MergeStatus](docs/Model/MergeStatus.md)
- [Milestone](docs/Model/Milestone.md)
- [MilestoneActionRequest](docs/Model/MilestoneActionRequest.md)
- [MilestoneCounts](docs/Model/MilestoneCounts.md)
- [MilestoneCountsDue](docs/Model/MilestoneCountsDue.md)
- [MilestoneCountsForge](docs/Model/MilestoneCountsForge.md)
- [MilestoneCountsState](docs/Model/MilestoneCountsState.md)
- [MilestoneForge](docs/Model/MilestoneForge.md)
- [MilestoneIssue](docs/Model/MilestoneIssue.md)
- [MilestoneIssueClosedBy](docs/Model/MilestoneIssueClosedBy.md)
- [MilestoneIssueLink](docs/Model/MilestoneIssueLink.md)
- [MilestoneIssues](docs/Model/MilestoneIssues.md)
- [MilestoneIssuesMilestone](docs/Model/MilestoneIssuesMilestone.md)
- [MilestoneList](docs/Model/MilestoneList.md)
- [MissedSchedule](docs/Model/MissedSchedule.md)
- [MissedScheduledRun](docs/Model/MissedScheduledRun.md)
- [NavCounts](docs/Model/NavCounts.md)
- [NavIssueCount](docs/Model/NavIssueCount.md)
- [NavPullRequestCount](docs/Model/NavPullRequestCount.md)
- [NeedsYouCount](docs/Model/NeedsYouCount.md)
- [NeedsYouList](docs/Model/NeedsYouList.md)
- [Notice](docs/Model/Notice.md)
- [PageAutoUpdate](docs/Model/PageAutoUpdate.md)
- [PageAutoUpdateRequest](docs/Model/PageAutoUpdateRequest.md)
- [Person](docs/Model/Person.md)
- [PollCost](docs/Model/PollCost.md)
- [ProviderStatus](docs/Model/ProviderStatus.md)
- [PublishedPackage](docs/Model/PublishedPackage.md)
- [PublishedRelease](docs/Model/PublishedRelease.md)
- [PullRequest](docs/Model/PullRequest.md)
- [PullRequestActionRequest](docs/Model/PullRequestActionRequest.md)
- [PullRequestAutoUpdateRequest](docs/Model/PullRequestAutoUpdateRequest.md)
- [PullRequestBotCancelRequest](docs/Model/PullRequestBotCancelRequest.md)
- [PullRequestBotRebaseRequest](docs/Model/PullRequestBotRebaseRequest.md)
- [PullRequestChecks](docs/Model/PullRequestChecks.md)
- [PullRequestDetails](docs/Model/PullRequestDetails.md)
- [PullRequestHideRequest](docs/Model/PullRequestHideRequest.md)
- [PullRequestMergeQueued](docs/Model/PullRequestMergeQueued.md)
- [PullRequestMergeRequest](docs/Model/PullRequestMergeRequest.md)
- [PullRequestMergeResult](docs/Model/PullRequestMergeResult.md)
- [PullRequestMilestone](docs/Model/PullRequestMilestone.md)
- [PullRequestStatus](docs/Model/PullRequestStatus.md)
- [QueuedAction](docs/Model/QueuedAction.md)
- [QueuedActionRequest](docs/Model/QueuedActionRequest.md)
- [RateLimitBudget](docs/Model/RateLimitBudget.md)
- [RateLimitedError](docs/Model/RateLimitedError.md)
- [Reaction](docs/Model/Reaction.md)
- [Reactions](docs/Model/Reactions.md)
- [ReferenceRef](docs/Model/ReferenceRef.md)
- [ReferenceState](docs/Model/ReferenceState.md)
- [ReferenceStates](docs/Model/ReferenceStates.md)
- [ReferenceStatesRequest](docs/Model/ReferenceStatesRequest.md)
- [RefreshDashboardRequest](docs/Model/RefreshDashboardRequest.md)
- [ReleaseCounts](docs/Model/ReleaseCounts.md)
- [ReleaseCountsRepositoriesInner](docs/Model/ReleaseCountsRepositoriesInner.md)
- [ReleaseDetails](docs/Model/ReleaseDetails.md)
- [ReleaseForge](docs/Model/ReleaseForge.md)
- [Releases](docs/Model/Releases.md)
- [RepoDefaultRequest](docs/Model/RepoDefaultRequest.md)
- [RepoDefaults](docs/Model/RepoDefaults.md)
- [RepoIgnoreRequest](docs/Model/RepoIgnoreRequest.md)
- [RepoStatus](docs/Model/RepoStatus.md)
- [ReviewState](docs/Model/ReviewState.md)
- [RunByHand](docs/Model/RunByHand.md)
- [RunWorkflowRequest](docs/Model/RunWorkflowRequest.md)
- [RunnableWorkflow](docs/Model/RunnableWorkflow.md)
- [RunnableWorkflows](docs/Model/RunnableWorkflows.md)
- [ScheduleLine](docs/Model/ScheduleLine.md)
- [ScheduleReason](docs/Model/ScheduleReason.md)
- [ScheduleRun](docs/Model/ScheduleRun.md)
- [ScheduledFailure](docs/Model/ScheduledFailure.md)
- [ScheduledRerun](docs/Model/ScheduledRerun.md)
- [ScheduledRerunRequest](docs/Model/ScheduledRerunRequest.md)
- [ScheduledRunChecks](docs/Model/ScheduledRunChecks.md)
- [ScheduledRunFailedJobs](docs/Model/ScheduledRunFailedJobs.md)
- [ScheduledWorkflow](docs/Model/ScheduledWorkflow.md)
- [ScheduledWorkflows](docs/Model/ScheduledWorkflows.md)
- [ServerEvent](docs/Model/ServerEvent.md)
- [ServerEventFacets](docs/Model/ServerEventFacets.md)
- [ServerEventKind](docs/Model/ServerEventKind.md)
- [ServerEventPage](docs/Model/ServerEventPage.md)
- [SessionUser](docs/Model/SessionUser.md)
- [SettingsResponse](docs/Model/SettingsResponse.md)
- [SettingsSummary](docs/Model/SettingsSummary.md)
- [SetupForgejo](docs/Model/SetupForgejo.md)
- [SetupForgejoChoices](docs/Model/SetupForgejoChoices.md)
- [SetupGitHub](docs/Model/SetupGitHub.md)
- [SetupInstallation](docs/Model/SetupInstallation.md)
- [SetupResponse](docs/Model/SetupResponse.md)
- [SharedFailure](docs/Model/SharedFailure.md)
- [ShippedRelease](docs/Model/ShippedRelease.md)
- [SignInReturnTo](docs/Model/SignInReturnTo.md)
- [StackPosition](docs/Model/StackPosition.md)
- [StackRef](docs/Model/StackRef.md)
- [StartGitHubConnectionRequest](docs/Model/StartGitHubConnectionRequest.md)
- [StartMergeStackJob409Response](docs/Model/StartMergeStackJob409Response.md)
- [Status](docs/Model/Status.md)
- [SubIssueProgress](docs/Model/SubIssueProgress.md)
- [UnreadScheduleRepository](docs/Model/UnreadScheduleRepository.md)
- [UpdateRequest](docs/Model/UpdateRequest.md)
- [VerifyForgejoInstanceRequest](docs/Model/VerifyForgejoInstanceRequest.md)
- [Version](docs/Model/Version.md)
- [WebhookEnsureRequest](docs/Model/WebhookEnsureRequest.md)
- [WebhookFactComparison](docs/Model/WebhookFactComparison.md)
- [WebhookFactFieldDifference](docs/Model/WebhookFactFieldDifference.md)
- [WebhookFactStats](docs/Model/WebhookFactStats.md)
- [WorkflowInput](docs/Model/WorkflowInput.md)

## Authorization

Authentication schemes defined for the API:
### bearerAuth

- **Type**: Bearer authentication

### cookieAuth

- **Type**: API key
- **API key parameter name**: forge_dashboard_session
- **Location**: 


## Tests

To run the tests, use:

```bash
composer install
vendor/bin/phpunit
```

## Author



## About this package

This PHP package is automatically generated by the [OpenAPI Generator](https://openapi-generator.tech) project:

- API version: `2.0.0`
    - Package version: `0.1.0`
    - Generator version: `7.25.0`
- Build package: `org.openapitools.codegen.languages.PhpClientCodegen`
