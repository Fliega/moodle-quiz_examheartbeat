# Exam Heartbeat quiz report for Moodle

A quiz report plugin that adds *Exam Heartbeat* to the *Results* menu of every quiz. It is the optional companion of
[`local_examheartbeat`](https://github.com/Fliega/moodle-local_examheartbeat), which provides the exam dashboard and the
exam report.

![Moodle 5.0 to 5.2](https://img.shields.io/badge/Moodle-5.0%20to%205.2-f98012)
[![License: GPL v3 or later](https://img.shields.io/badge/license-GPL--3.0--or--later-blue)](LICENSE)

[Features](#features) · [Compatibility](#compatibility) · [Installation](#installation) ·
[Main plugin](https://github.com/Fliega/moodle-local_examheartbeat) · [Changelog](CHANGELOG.md) · [Support](SUPPORT.md)

## Overview

Teachers usually look for exam information in the *Results* menu of a quiz. This plugin adds the entry *Exam Heartbeat*
there and forwards to the matching page of the main plugin. It has no pages, settings or data of its own.

All monitoring functions are part of `local_examheartbeat` and also work without this companion. If it is removed, no
exam data is affected.

> **Status:** This is a beta release. Test it on a staging site before using it in production.

## Features

- Opens the live dashboard while learners are taking the quiz, and also when no monitoring data exists yet
- Opens the exam report when monitored attempts exist and no unfinished attempt has reported within the last five minutes
- Opens the dashboard instead of the report for users without the capability `local/examheartbeat:report`

## Compatibility

| | |
| --- | --- |
| Component | `quiz_examheartbeat` |
| Install path | `mod/quiz/report/examheartbeat` |
| Moodle | 5.0 to 5.2 |
| PHP | 8.2 or later, as required by the Moodle release |
| Databases | As supported by the main plugin. The report has no tables of its own. |
| Release | 1.4.0 (beta) |
| Dependencies | `local_examheartbeat`, version 2026121016 or later |

## Installation

1. Install [`local_examheartbeat`](https://github.com/Fliega/moodle-local_examheartbeat) first. Moodle refuses to install
   this plugin without it and reports the missing dependency on the plugin check page.
2. Copy this plugin to `mod/quiz/report/examheartbeat` (`public/mod/quiz/report/examheartbeat` in Moodle 5.1 and later),
   or clone it:

   ```sh
   git clone https://github.com/Fliega/moodle-quiz_examheartbeat.git mod/quiz/report/examheartbeat
   ```

3. Open *Site administration > Notifications* and complete the installation.

## Usage

Open a quiz and choose *Results > Exam Heartbeat*.

Without this plugin, the same pages are available through the button on the quiz page, the quiz settings menu, the
*Exam operations center* in the course menu, or directly:

- Dashboard: `/local/examheartbeat/monitor.php?cmid=<course module id>`
- Exam report: the same address with `&open=report`

## Capabilities

| Capability | Default roles | Purpose |
| --- | --- | --- |
| `quiz/examheartbeat:view` | Teacher, editing teacher, manager | See the entry in the quiz results |

The default permissions are copied from `mod/quiz:viewreports`. Opening the entry also needs `local/examheartbeat:view`,
and the report needs `local/examheartbeat:report`. Both belong to the main plugin.

## Security and privacy

- The plugin stores no personal data and provides no web services.
- The pages it opens check their own capabilities and group restrictions.
- The [privacy notes](https://github.com/Fliega/moodle-local_examheartbeat/blob/main/docs/PRIVACY.md) of the main plugin
  describe the data that exam monitoring collects.

## Known limitations

- The plugin has no function without `local_examheartbeat`. If the main plugin is removed, the entry shows an error and
  this plugin should be uninstalled as well.
- An exam in which all learners lose their connection for more than five minutes opens the report instead of the
  dashboard. The dashboard remains available through the quiz settings menu.

## Support and contributing

- Questions, bug reports and feature requests: [SUPPORT.md](SUPPORT.md)
- Security problems: [SECURITY.md](SECURITY.md)
- Development and pull requests: [CONTRIBUTING.md](CONTRIBUTING.md)
- Version history: [CHANGELOG.md](CHANGELOG.md)

## License

Copyright 2026 [Fliega](https://github.com/Fliega). Licensed under the [GNU General Public License v3 or later](LICENSE).
Provided without warranty; use at your own risk.
