#!/bin/bash

# Crear estructura base
mkdir -p proyecto/css/user
mkdir -p proyecto/css/admin
mkdir -p proyecto/img/avatars
mkdir -p proyecto/img/buttons
mkdir -p proyecto/img/products
mkdir -p proyecto/img/pets
mkdir -p proyecto/js/validations
mkdir -p proyecto/js/effects
mkdir -p proyecto/tpl
mkdir -p proyecto/php

# Crear archivos
echo "" > proyecto/index.php
echo "" > proyecto/css/user/estilo.css
echo "" > proyecto/css/admin/estilo.css
echo "" > proyecto/js/validations/login.js
echo "" > proyecto/js/validations/register.js
echo "" > proyecto/js/effects/panels.js
echo "" > proyecto/tpl/main.tpl
echo "" > proyecto/tpl/login.tpl
echo "" > proyecto/tpl/register.tpl
echo "" > proyecto/tpl/panel.tpl
echo "" > proyecto/tpl/profile.tpl
echo "" > proyecto/tpl/crud.tpl
echo "" > proyecto/php/create.php
echo "" > proyecto/php/read.php
echo "" > proyecto/php/update.php
echo "" > proyecto/php/delete.php
echo "" > proyecto/php/dbconect.php

echo "Estructura de 'proyecto' creada correctamente."