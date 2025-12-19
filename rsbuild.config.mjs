import { defineConfig } from "@rsbuild/core";
import { pluginSass } from "@rsbuild/plugin-sass";

export default defineConfig({
	performance: {
		chunkSplit: {
			strategy: "all-in-one",
		},
	},
	source: {
		entry: {
			styles: "./assets/scss/styles.scss",
		},
	},
	dev: {
		writeToDisk: true,
		hmr: false,
		assetPrefix: "./",
	},
	output: {
		assetPrefix: "./",
		distPath: {
			root: "./assets/css",
			js: "",
			css: "",
			font: "",
			svg: "",
		},
		filenameHash: false,
	},
	plugins: [
		pluginSass({
			sassLoaderOptions: {
				api: "legacy",
			},
		}),
	],
});
