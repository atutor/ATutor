
# ATutor Readme:

## About 

ATutor is a learning management system to continue professional development for teachers, career developers, and academic research. It is written in PHP in a cross platform operating system.

## Features
Two accessibility features in the system are text alternatives for all visual elements and keyboard access to all elements of the program. With these features, a blind person can listen to the entire interface of the system with the help of a screen reader, and he or she can access the system without needing a mouse. These features also allow ATutor to adapt to a wide variety of technologies including cell phones, personal data assistants (PDAs), and text-based Web browsers, to name a few. ATutor is also designed for adaptability to any of several teaching and learning scenarios. There are four main areas that reflect this design principle: themes, privileges, tool modules, and groups

## Installation

### System Requirements

- **PHP 8.0+** (tested up to PHP 8.3) with the following extensions:
  - `mysqli` **(required; the old `mysql` extension was removed in PHP 7)**
  - `mbstring` **(required for upgrades and multilingual content)**
  - `zlib`
  - `gd` (for image processing)
  - `openssl` (for HTTPS and mail)
- **MySQL 5.7+** or **MariaDB 10.2+**
  - MySQL strict mode (`STRICT_TRANS_TABLES`, `NO_ZERO_DATE`) is supported as of this release.
- A web server such as Apache or Nginx

To install missing PHP extensions on Debian/Ubuntu:
```bash
sudo apt-get install php-mbstring php-mysqli php-zlib php-gd php-openssl
```

> **Note:** This release drops support for PHP 5.x/7.x. If you are upgrading from an older ATutor version, ensure your server is running PHP 8.0 or later.

### Installing ATutor

To install ATutor, point your web browser to the installation directory where ATutor was extracted, and follow the Installer's instructions.
e.g. http://localhost/ATutor

*For full installation instructions see:* https://atutor.github.io/atutor/docs/installation

### Installing from a Github Clone
 
  1. Fork ATutor into your own Github account, at: https://github.com/atutor/ATutor

  2. Clone ATutor from the fork you created into the document root of your webserver (for convenience), with:git clone                      https://github.com/yourname/ATutor.git 

  3.  Before running the Installer, create an empty config.inc.php file in the ATutor/include/ directory. If you have a command line to work from, while          located in the ATutor directory, create the file with: touch include/config.inc.php

  4. Follow the installation instructions at the link above.

  5. Or, follow the instructions given by the ATutor Installer.

## How to contribute
 
If you want to contribute to ATutor follow the instructions below or on https://atutor.github.io/atutor/docs/dev_with_github.html
 1. Fork the repository and create clone
 2. Create a new branch to work in
 3. Edit and create new files within your new branch
 4. Make sure your branch is up to date with the master branch
 5. Merge pull requests into master branch

For additional ATutor documentation, see the ATutor Handbook in ATutor, or at the following links:

  - Administrators
  https://atutor.github.io/atutor/handbook/admin.html

  - Instructors:
  https://atutor.github.io/atutor/handbook/instructor.html

  - Users:
  https://atutor.github.io/atutor/handbook/users.html

## Compatibility & Known Issues

- **PHP 8.3:** This release includes extensive PHP 8 compatibility fixes for removed functions (`create_function`, `split`, `eregi`, `each`, `set_magic_quotes_runtime`, etc.), strict typing errors, and MySQL strict mode.
- **MySQL Strict Mode:** Previously caused fatal errors on date columns and null defaults. Resolved by replacing bareword constants, using `NOW()` for timestamps, and guarding `NULL` inserts.
- **Third-party libraries:** Bundled libraries (nusoap, phpmailer, phpseclib, PEAR XML_HTMLSax) have been patched for PHP 8 survival. Some legacy libraries still emit deprecation warnings but are functional.
- **Security hardening:** Recent commits fixed reflected XSS, CSRF bypass, open redirect, path traversal, arbitrary file upload, stored XSS, SSRF/LFI, and missing auth checks.
  
## Developers
 
- Inclusive Design Research Centre
- OCAD University
- ATutorSpaces

## License
 
GPL

## [Website Link](https://atutor.github.io/)

## [Report Issues](https://github.com/atutor/ATutor/issues)

-----------
Have fun, and take it places!

-Greg
