# Registers a Windows scheduled task that sends appointment reminders every day.
# Run once from the project folder in PowerShell:
#   powershell -ExecutionPolicy Bypass -File scripts\schedule_reminders.ps1
# Options: -PhpPath "C:\xampp\php\php.exe" -At "18:00"
# Remove it later with: Unregister-ScheduledTask -TaskName "SaltPepperCare-Reminders"
# (On Linux use cron instead:  0 18 * * * php /path/to/project/scripts/send_reminders.php)

param(
    [string]$PhpPath = "C:\xampp\php\php.exe",
    [string]$At = "18:00"
)

$script = Join-Path $PSScriptRoot "send_reminders.php"
if (-not (Test-Path $PhpPath)) { throw "php.exe not found at $PhpPath (use -PhpPath)." }
if (-not (Test-Path $script)) { throw "send_reminders.php not found next to this script." }

$action = New-ScheduledTaskAction -Execute $PhpPath -Argument "`"$script`"" -WorkingDirectory (Split-Path $PSScriptRoot -Parent)
$trigger = New-ScheduledTaskTrigger -Daily -At $At
Register-ScheduledTask -TaskName "SaltPepperCare-Reminders" -Action $action -Trigger $trigger `
    -Description "Salt & Pepper Care: e-mails reminders for tomorrow's appointments" -Force | Out-Null

Write-Host "Scheduled task 'SaltPepperCare-Reminders' created: every day at $At."
