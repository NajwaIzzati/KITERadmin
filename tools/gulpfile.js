import { cleanTask } from "./gulp/clean.js";
import {
  localHostTask,
  reloadTask,
  watchTask,
watchHTMLTask,
  watchSCSSTask,
  watchJSTask,
} from "./gulp/watch.js";
import {
  // rtlTask,
  // buildBundleTask,
  compileTask,
} from "./gulp/compile.js";

// Clean tasks:
export { cleanTask as clean };

// Watch tasks:
export { localHostTask as localhost };
export { reloadTask as reload };
export { watchTask as watch };
export { watchHTMLTask as watchHTML };
export { watchSCSSTask as watchSCSS };
export { watchJSTask as watchJS };

// Main tasks:
// export { rtlTask as rtl };
// export { buildBundleTask as buildBundle };
export { compileTask as compile };

// Entry point:
export default compileTask;
