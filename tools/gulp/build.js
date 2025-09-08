import chalk from 'chalk';
import { config } from "./../gulp.config.js";

let build = Object.assign(config, {});
console.log(chalk.yellowBright(`Using gulp config file: "gulp.config.js"`));

// Exports
export { build };
