# GitHub CLI (`gh`) Cheat Sheet

A practical list of the GitHub CLI commands you'll use most often.\
`gh` is the official GitHub command-line tool. It works alongside Git
(`git`): use **Git** for local version control, and **`gh`** for
GitHub-specific tasks.

## 1. First-time setup

``` bash
gh --version
gh auth login
gh auth status
gh auth logout
```

-   `gh auth login` --- sign in to GitHub (usually choose GitHub.com,
    HTTPS or SSH, and authenticate in your browser).
-   `gh auth status` --- check which account is signed in.

## 2. Create a GitHub repository remotely

### Create a remote repo from your current local project

Run these commands inside your project folder:

``` bash
git init
git add .
git commit -m "Initial commit"
gh repo create
```

Follow the prompts to choose the repository name, visibility
(public/private), and whether to add the current folder as the remote
and push it.

### Create, connect, and push in one command

If your current folder is already a Git repository and has at least one
commit:

``` bash
gh repo create REPO-NAME --private --source=. --remote=origin --push
```

Use `--public` instead of `--private` if you want a public repository.

### Create an empty remote repository

``` bash
gh repo create REPO-NAME --private
```

Then connect your local repository and push:

``` bash
git remote add origin https://github.com/USERNAME/REPO-NAME.git
git branch -M main
git push -u origin main
```

Replace `USERNAME` and `REPO-NAME` with your GitHub username and
repository name.

## 3. Clone and open repositories

``` bash
gh repo clone OWNER/REPO
gh repo clone https://github.com/OWNER/REPO
gh repo view
gh repo view OWNER/REPO
gh repo view --web
gh repo list
gh repo list OWNER
```

-   `gh repo clone` --- download a repository and set up its Git remote.
-   `gh repo view` --- show repository information.
-   `gh repo view --web` --- open the repository in your browser.
-   `gh repo list` --- list repositories you own or can access.

## 4. Everyday Git commands

These are **Git** commands, not `gh` commands, but you'll use them
constantly:

``` bash
git status
git add .
git add FILE-NAME
git commit -m "Describe the change"
git push
git pull
git fetch
git log --oneline
git diff
git branch
git switch BRANCH-NAME
git switch -c NEW-BRANCH
git merge BRANCH-NAME
```

Typical daily workflow:

``` bash
git status
git add .
git commit -m "Fix login validation"
git push
```

To get the latest changes from the remote:

``` bash
git pull
```

## 5. Branches and pull requests

``` bash
gh pr list
gh pr status
gh pr view
gh pr view --web
gh pr create
gh pr checkout PR-NUMBER
gh pr diff
gh pr checks
gh pr merge
```

-   `gh pr create` --- create a pull request from your current branch.
-   `gh pr checkout 12` --- check out pull request number 12 locally.
-   `gh pr checks` --- view CI/check results for a pull request.
-   `gh pr merge` --- merge a pull request (review the target and
    options before confirming).

## 6. Issues

``` bash
gh issue list
gh issue status
gh issue view ISSUE-NUMBER
gh issue create
gh issue close ISSUE-NUMBER
gh issue reopen ISSUE-NUMBER
gh issue comment ISSUE-NUMBER --body "Comment text"
```

## 7. Releases

``` bash
gh release list
gh release view
gh release create v1.0.0
gh release create v1.0.0 --generate-notes
gh release download v1.0.0
```

For a release with build files attached:

``` bash
gh release create v1.0.0 ./dist/app.zip --generate-notes
```

## 8. Useful help commands

``` bash
gh help
gh help repo
gh help pr
gh repo create --help
gh pr create --help
git help
git help push
```

When you forget a command, `--help` is often the fastest reminder.

## 9. Quick command memory

  ----------------------------------------------------------------------------------------
  What you want to do                 Command
  ----------------------------------- ----------------------------------------------------
  Sign in to GitHub                   `gh auth login`

  Check sign-in                       `gh auth status`

  Create remote repo from current     `gh repo create --source=. --remote=origin --push`
  folder and push                     

  Clone a repo                        `gh repo clone OWNER/REPO`

  Open current repo in browser        `gh repo view --web`

  List your repos                     `gh repo list`

  Check local changes                 `git status`

  Stage all changes                   `git add .`

  Save a commit                       `git commit -m "message"`

  Upload commits                      `git push`

  Download and integrate remote       `git pull`
  changes                             

  List pull requests                  `gh pr list`

  Create a pull request               `gh pr create`

  List issues                         `gh issue list`

  Create an issue                     `gh issue create`
  ----------------------------------------------------------------------------------------

## Important: `gh` vs `git`

-   **`git`** manages your local repository, commits, branches, and
    synchronization.
-   **`gh`** manages GitHub features such as remote repositories, pull
    requests, issues, and releases.

For example, `gh repo create` creates a repository on GitHub. `git push`
sends your local commits to that remote repository.
