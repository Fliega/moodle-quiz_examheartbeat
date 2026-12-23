# Changelog

## 1.4.1

- The report opens again. Version 1.4.0 used a class that Moodle 5.0 removed, so the entry in the Results menu ended with
  an error on every supported Moodle version.
- Supports Moodle 5.3.
- Adds PHPUnit and Behat tests, and a check of every change against the supported Moodle versions.

## 1.4.0

First public release.

- Adds Exam Heartbeat to the Results menu of every quiz. It opens the live dashboard while learners are taking the quiz
  and the exam report afterwards.
- Requires `local_examheartbeat`.
