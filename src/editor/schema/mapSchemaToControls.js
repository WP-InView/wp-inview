// ... zostawiasz wszystko co tam już masz

export const getFieldsUI = (animationUI) => {
	const fields = animationUI?.fields;
	return fields && typeof fields === "object" && !Array.isArray(fields) ? fields : {};
};

export const getFieldMeta = (fieldsUI, key) => {
	const meta = fieldsUI?.[key];
	return meta && typeof meta === "object" && !Array.isArray(meta) ? meta : null;
};
