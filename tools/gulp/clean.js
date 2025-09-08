import { deleteAsync } from 'del';
import { build } from "./build.js";
import { getApp } from "./helpers.js";

// task to clean and delete dist directory content
const getPaths = () => {
  const paths = ['!config'];
  const outputs = build.config.dist;
  outputs.forEach((output) => {
    paths.push(output.replace("{app}", getApp()));
  });

  const realpaths = [];
  paths.forEach((path) => {
    realpaths.push(path + "/*");
  });

  return realpaths;
};

export const cleanTask = () => {
  return deleteAsync(getPaths(), { force: true });
};
