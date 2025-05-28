#!/bin/bash
powershell.exe -Command "
\$taskCmd = '\"\"C:\\php-8.3.21\\php.exe\" \"C:\\rtCamp\\github-timeline-jdhote\\src\\cron.php\"\"';
Start-Process schtasks -ArgumentList '/Create','/SC','MINUTE','/MO','5','/TN','GitHubEmailCron','/TR',\$taskCmd,'/F' -NoNewWindow -Wait
"

if [ $? -eq 0 ]; then
  echo 'CRON job registered to run cron.php every 5 minutes.'
else
  echo 'Failed to register scheduled task.'
fi






